# GLPI AutoMaintenance Plugin

A comprehensive GLPI plugin that automatically creates maintenance tasks for various asset types based on predefined rules.

## Features

- **Automatic Maintenance Scheduling**: Create maintenance tasks for Computers, Printers, Network Equipment, and other assets
- **Flexible Rules Engine**: Define maintenance frequency, types, and target entities
- **Integrated Ticketing**: Automatically creates GLPI tickets for maintenance tasks
- **Comprehensive Logging**: Track all maintenance activities
- **Cron Integration**: Daily automated checks for due maintenance
- **User-Friendly Interface**: Easy configuration through GLPI's web interface

## Requirements

- GLPI 10.0.0 to 10.1.0
- PHP 7.4 or higher
- MySQL/MariaDB database

## Installation

1. Download the plugin archive
2. Extract to `plugins/automaintenance/` in your GLPI installation
3. Login to GLPI as administrator
4. Navigate to Setup > Plugins
5. Find "Auto Maintenance" and click Install
6. Activate the plugin

## Configuration

### Initial Setup

1. Go to Tools > Auto Maintenance Configuration
2. Enable the plugin
3. Set the default maintenance team
4. Save configuration

### Creating Maintenance Rules

1. In the Auto Maintenance configuration page, click "Add New Rule"
2. Configure:
   - **Name**: Descriptive name for the rule
   - **Asset Type**: Type of assets to maintain (Computer, Printer, etc.)
   - **Frequency**: How often maintenance should occur (in days)
   - **Maintenance Type**: Type of maintenance (Antivirus Update, Hardware Inspection, etc.)
   - **Target Entity**: Which entity the rule applies to
   - **Active**: Enable/disable the rule

### Maintenance Types

The plugin supports several predefined maintenance types:
- Antivirus Update
- Hardware Inspection
- Software Update
- Physical Cleaning
- Backup Check
- Performance Check

## How It Works

1. **Rule Processing**: The cron task runs daily and checks all active maintenance rules
2. **Due Date Calculation**: For each rule, it calculates which assets are due for maintenance based on the frequency
3. **Ticket Creation**: Creates GLPI tickets for assets requiring maintenance
4. **Team Assignment**: Assigns tickets to the configured maintenance team
5. **Asset Linking**: Links the relevant asset to the created ticket
6. **Logging**: Records all actions in the maintenance log

## Cron Task

The plugin registers a cron task that should be configured to run regularly:

- **Task Name**: `automaintenance`
- **Class**: `PluginAutomaintenanceConfig`
- **Recommended Frequency**: Every hour
- **Mode**: External (can be run via CLI)

### Manual Cron Execution

You can manually run the maintenance check using:

```bash
php bin/console glpi:cron --cycle=1 --tasks=automaintenance
```

## Database Schema

The plugin creates two main tables:

### `glpi_plugin_automaintenance_configs`
Stores maintenance rules configuration

### `glpi_plugin_automaintenance_logs`
Stores logs of all maintenance activities

## Permissions

The plugin uses the standard GLPI permission system. Users need the following rights:
- **Read**: View maintenance rules and logs
- **Update**: Create and modify maintenance rules
- **Create**: Add new maintenance rules
- **Delete**: Remove maintenance rules

## Extending the Plugin

The plugin is designed to be modular and extensible:

### Adding New Maintenance Types

Edit the `$maintenance_types` array in `PluginAutomaintenanceRule::showForm()`

### Adding New Asset Types

Edit the `$itemtypes` array in the same method

### Custom Ticket Templates

Modify the `createMaintenanceTicket()` method in `PluginAutomaintenanceConfig`

### Email Notifications

Extend the `processMaintenanceRule()` method to add email functionality

## Troubleshooting

### Common Issues

1. **Cron not running**: Ensure the GLPI cron system is properly configured
2. **No tickets created**: Check that rules are active and assets exist in the target entity
3. **Permission errors**: Verify user has appropriate rights to the plugin

### Debugging

Enable GLPI debug mode and check logs at:
- Setup > Logs > Software logs
- Tools > Auto Maintenance > Maintenance Logs (plugin-specific logs)

## Support

For bug reports and feature requests, please create an issue in the project repository.

## License

This plugin is licensed under the GNU General Public License v2.0 or later.