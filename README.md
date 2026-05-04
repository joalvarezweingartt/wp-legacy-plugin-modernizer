# WordPress Plugin Legacy Upgrader

[![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green)](LICENSE)

**WordPress plugin modernization: PHP 5.x procedural → modern namespaced PHP with Composer, WP REST API, and tests.**

---

## 📋 Overview

This repository demonstrates how to take a legacy WordPress plugin written in PHP 5.x procedural style and modernize it step by step:

- **Legacy** (`legacy/`): Original plugin with direct mysql_* queries, no namespaces, old WP API
- **Modern** (`modern/`): Refactored plugin with Composer autoloading, WP REST API, proper testing

---

## 🚀 Quick Start

```bash
# Install modern plugin dependencies
cd modern && composer install

# Run tests
cd modern && vendor/bin/phpunit
```

---

## 📁 Structure

```
wp-legacy-plugin-modernizer/
├── legacy/
│   └── plugin.php          # Original procedural plugin
├── modern/
│   ├── src/
│   │   ├── Plugin.php      # Main plugin class
│   │   ├── Admin/
│   │   │   └── SettingsPage.php
│   │   └── Api/
│   │       └── EndpointController.php  # WP REST API
│   ├── tests/
│   │   └── PluginTest.php
│   ├── composer.json
│   └── phpunit.xml.dist
├── .github/workflows/ci.yml
├── composer.json
├── Makefile
└── README.md
```

---

## 👤 Author

**Joshua** — Neuraldev LLC
GitHub: [@joalvarezweingartt](https://github.com/joalvarezweingartt)
