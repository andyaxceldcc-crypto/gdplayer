# GDPlayer Plugins Development Guide

This document describes the structure, lifecycle, routing, synchronization, and step-by-step creation/reproduction of plugins in GDPlayer.

---

## 1. Plugin Directory Architecture & Structure

Each GDPlayer plugin is packaged as a ZIP archive with the following directory structure:

```text
plugin-folder-name/
├── plugin.json
├── views/
│   ├── backend/
│   │   ├── config.php
│   │   └── index.php
│   └── frontend/
│       └── index.php
└── [any other additional files or folders]
```

### Main Directories & Files Explanation:
- **`plugin.json`**: The manifest file that defines the plugin's metadata. This file **must** reside at the root of the ZIP archive.
- **`views/backend/`**: Contains the administration pages for the plugin (e.g., configuration page, admin dashboard).
- **`views/frontend/`**: Contains the public-facing pages for the plugin.

---

## 2. `plugin.json` Specification

The `plugin.json` file contains the basic configuration of the plugin in JSON format. Below is an example of `plugin.json`:

```json
{
  "name": "My Sample Plugin",
  "folder": "my-sample-plugin",
  "version": "1.0.0",
  "use_cli": false,
  "keep_files": [
    "config.json"
  ],
  "config": {
    "icon_uri": "/plugins/my-sample-plugin/icon.png",
    "custom_setting": "default_value"
  }
}
```

### Manifest Keys Description:
| Key | Data Type | Required | Description |
| :--- | :--- | :--- | :--- |
| `name` | String | Yes | Unique name identifying your plugin. |
| `folder` | String | Yes | Target directory name for installation. |
| `version` | String | Yes | Version string of the plugin (e.g. `1.0.0`). |
| `use_cli` | Boolean | No | If `true`, the plugin is extracted directly to the root project directory (`BASE_DIR`). If `false` (default), it is installed inside the `plugins/` directory. |
| `keep_files` | Array | No | List of files that should not be overwritten during updates or upgrades. |
| `config` | Object | No | Default configuration schema/parameters for the plugin saved to the database. |

---

## 3. Database & Plugin Lifecycle

Plugin settings and statuses are recorded in the database under the `tb_plugins` table:

```sql
CREATE TABLE IF NOT EXISTS `tb_plugins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `folder` varchar(50) NOT NULL,
  `config` text NOT NULL,
  `status` tinyint(1) unsigned NOT NULL DEFAULT '0',
  `created` int(10) unsigned NOT NULL DEFAULT '0',
  `updated` int(10) unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name_folder` (`name`,`folder`)
);
```

### Lifecycle Workflows:

1. **Installation (`install.php`)**:
   - The master server validates the uploaded ZIP file to ensure `plugin.json` is present at the root.
   - It performs directory traversal prevention checks. Core directories (such as `includes`, `public`, `themes`, `resources`, `vendor`, `cache`, `tmp`) are forbidden for installation.
   - If the target folder already exists and has a matching plugin name but a different version, it is treated as an upgrade. If the version is identical, installation is rejected. If a conflict occurs (different plugin name on the same folder), a random suffix (`_xxxx`) is appended to the folder.
   - Extracted files are copied to `plugins/<folder>/` (or the root if `use_cli` is `true`), keeping files defined in `keep_files` intact during upgrades.
   - The database record in `tb_plugins` is created or updated. The default status is inactive (`0`).
   - Trigger sync to load balancers.

2. **Configuration (`config.php`)**:
   - Admin configurations are loaded dynamically via URL query parameters: `?id=<plugin_id>&page=<page_name>`.
   - **Config Page Path Fallback Logic**:
     - When rendering the configuration page (where `page` defaults to or is set to `config`), the system checks if `views/backend/config.php` exists.
     - If it is missing, the system falls back to look for `views/config.php` (as configuration pages are implicitly backend-only).
     - Other pages are loaded directly from `views/<page_name>.php`.
   - Offers a manual file sync feature (`&sync=1`), which builds a temporary ZIP of the plugin folder and send notify to all load balancers to download the plugin file.

3. **Load Balancer Synchronization (`sync.php`)**:
   - Master server triggers `/admin/plugins/sync` webhooks on active load balancers on install, uninstall, or file sync events.
   - Receives ZIP files or deletion actions to replicate changes instantly across the cluster.

4. **Uninstallation (`uninstall.php`)**:
   - Removes the database record from `tb_plugins`.
   - Deletes the plugin directory recursively on the master server.
   - Dispatches deletion requests to all active load balancers.

---

## 4. Routing & Page Resolution

URLs are processed by `GDPlayer\Service\PluginManager::dispatchPluginPage()` using the `'p'` segment:

### A. Frontend Routes (Public-facing)
- **URL Format**: `http://domain.com/p/<plugin_folder>/<page_name>`
- **Resolved Path**: `plugins/<plugin_folder>/views/frontend/<page_name>.php`

### B. Backend Routes (Admin-facing)
- **URL Format**: `http://domain.com/admin/p/<plugin_folder>/<page_name>`
- **Resolved Path**: `plugins/<plugin_folder>/views/backend/<page_name>.php`

---

## 5. Step-by-Step Plugin Creation Guide

Follow these steps to build and install a sample plugin named **"Hello World"**:

### Step 1: Create local directory structure
Create a new directory named `hello-world` with the following structure:
```text
hello-world/
├── plugin.json
└── views/
    ├── backend/
    │   └── config.php
    └── frontend/
        └── index.php
```

### Step 2: Write `plugin.json`
Configure your manifest file:
```json
{
  "name": "Hello World Plugin",
  "folder": "hello-world",
  "version": "1.0.0",
  "config": {
    "icon_uri": ""
  }
}
```

### Step 3: Implement Frontend Page (`views/frontend/index.php`)
```php
<?php
declare(strict_types=1);

echo "<h1>Hello World from Frontend Plugin View!</h1>";
```

### Step 4: Implement Backend/Configuration Page (`views/backend/config.php`)
*(Alternatively, you can place this file directly under `views/config.php` thanks to the built-in fallback resolution)*
```php
<?php
declare(strict_types=1);

// Enforce admin authorization validation
\GDPlayer\Presentation\Views::adminValidation();

echo "<h2>Hello World Configuration Panel</h2>";
echo "<p>This is the backend administration view of your plugin.</p>";
```

### Step 5: Archive to ZIP
Select all contents of `hello-world/` (ensuring `plugin.json` is at the archive root) and compress them into `hello-world.zip`.

### Step 6: Install and Test
1. Log in to the GDPlayer Admin Dashboard.
2. Go to **Plugins** and upload your `hello-world.zip` file.
3. Activate the plugin from the list.
4. Test the frontend view by visiting `http://yourdomain.com/p/hello-world/index`.
5. Test the backend configuration by clicking **Config** on the plugins list page.

---

## 6. Dynamic Hook & Widget System (3-Layer)

GDPlayer supports a 3-layer dynamic injection system that allows plugins to render partial views (widgets), execute custom server-side logic (action hooks), and filter API responses (filter hooks).

### A. Twig Widget Slots
Allows plugins to insert template snippets (widgets) into predefined slots in backend templates.

#### Registration in `plugin.json`:
```json
{
  "widgets": {
    "backend.dashboard.sidebar_bottom": [
      {
        "template": "views/backend/widgets/hello-sidebar.twig",
        "priority": 10,
        "admin_only": true
      }
    ],
    "backend.videos.edit.form_bottom": [
      {
        "template": "views/backend/widgets/hello-form.twig",
        "priority": 20,
        "admin_only": false
      }
    ]
  }
}
```

* **Slot Name (Key)**: Predefined in the backend templates with the format `backend.{page}.{position}`.
* **`template`**: Path to the widget template relative to the plugin directory.
* **`priority`**: Rendering order (lower numbers render first).
* **`admin_only`**: If `true`, the widget is only rendered for administrators.

---

### B. PHP Action Hooks
Allows plugins to execute custom PHP scripts during specific application events (e.g., when a video is saved).

#### Registration in `plugin.json`:
```json
{
  "hooks": {
    "video.save": {
      "file": "hooks/on-video-save.php",
      "priority": 10
    },
    "video.edit.load": {
      "file": "hooks/on-video-edit-load.php",
      "priority": 10
    }
  }
}
```

#### Supported Hook Events:
| Hook Name | Trigger Point | Context Data (`$hookData`) |
| :--- | :--- | :--- |
| `video.save` | Triggered after a video is created or updated | `video_id`, `post_data`, `action` (`create`/`edit`), `insert_data`/`update_data` |
| `video.edit.load` | Triggered when the edit page for a video is loaded | `video_id`, `video_data` |

#### Implement Hook File (e.g., `hooks/on-video-save.php`):
```php
<?php
// Hook files automatically receive the $hookData array in their scope.
$videoId = $hookData['video_id'] ?? 0;
$postData = $hookData['post_data'] ?? [];

if ($videoId > 0 && isset($postData['hello_custom_field'])) {
    [$dbWrite] = \GDPlayer\Database\Conn::getInstance()->connect();
    if ($dbWrite !== null) {
        $stmt = $dbWrite->prepare("INSERT INTO tb_hello_plugin (vid, message) VALUES (?, ?) ON DUPLICATE KEY UPDATE message = VALUES(message)");
        $stmt->execute([$videoId, $postData['hello_custom_field']]);
    }
}

return $hookData;
```

---

### C. API Response Filter
A specialized hook that lets plugins modify or append metadata to the API response array (`/api/`) before it is encrypted and delivered.

#### Registration in `plugin.json`:
```json
{
  "hooks": {
    "api.response.filter": {
      "file": "hooks/api-response-filter.php",
      "priority": 10
    }
  }
}
```

#### Implement Filter File (e.g., `hooks/api-response-filter.php`):
```php
<?php
// The filter file receives two variables in its scope:
// $responseData - Current response data array (sources, tracks, title, etc.)
// $queryData - Original query parameters array

if (($responseData['status'] ?? '') !== 'ok') {
    return $responseData;
}

$videoId = (int) ($queryData['id'] ?? 0);
if ($videoId > 0) {
    [, $dbRead] = \GDPlayer\Database\Conn::getInstance()->connect();
    if ($dbRead !== null) {
        $stmt = $dbRead->prepare("SELECT message FROM tb_hello_plugin WHERE vid = ?");
        $stmt->execute([$videoId]);
        $hello = $stmt->fetch();
        if (!empty($hello['message'])) {
            $responseData['hello_message'] = $hello['message'];
        }
    }
}

return $responseData;
}
