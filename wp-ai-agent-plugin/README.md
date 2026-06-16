# AI Agent Builder Plugin for WordPress

A modular WordPress plugin with Phi-3 AI Agent capabilities for automated website design, development, and testing.

## Features

- **Multi-Agent System**: Five specialized AI agents working together
  - Planner Agent: Analyzes requirements and breaks down tasks
  - Designer Agent: Creates design systems and CSS
  - Developer Agent: Generates PHP, JavaScript, and HTML code
  - Tester Agent: Validates code and detects bugs
  - Self-Healing Agent: Fixes issues and optimizes code

- **Local AI Processing**: Uses Ollama API with Phi-3 model
- **Code Generation**: Automatically generates WordPress plugins, themes, and custom code
- **Export Options**: Download generated code as files or ZIP archives
- **REST API**: Full REST API support for integrations
- **Activity Logging**: Comprehensive logging system

## Requirements

- PHP 8.1+
- WordPress 6.0+
- Ollama running locally with Phi-3 model
- cURL extension

## Installation

### 1. Install Ollama

```bash
# macOS
brew install ollama

# Linux
curl https://ollama.ai/install.sh | sh

# Windows
# Download from https://ollama.ai/download
```

### 2. Pull Phi-3 Model

```bash
ollama pull phi3
```

### 3. Start Ollama

```bash
ollama serve
```

### 4. Install Plugin

```bash
# Clone or copy to WordPress plugins directory
cd wp-content/plugins
git clone <repository-url> wp-ai-agent-plugin

# Or upload via WordPress admin
```

### 5. Install Dependencies

```bash
cd wp-ai-agent-plugin
composer install --no-dev
npm install
npm run build
```

### 6. Activate Plugin

1. Go to WordPress Admin > Plugins
2. Activate "AI Agent Builder"
3. Navigate to AI Agent > Settings
4. Configure Ollama connection (default: http://localhost:11434)

## Development

### Setup

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Build assets
npm run build

# Watch for changes
npm run watch
```

### Code Standards

```bash
# Check PHP code standards
composer lint:php

# Fix PHP code standards
composer fix:php

# Check JavaScript code standards
npm run lint:js
```

### Testing

```bash
# Run PHPUnit tests
composer test

# Run with coverage
composer test:coverage
```

## File Structure

```
wp-ai-agent-plugin/
├── assets/
│   ├── css/
│   │   └── admin-style.css
│   └── js/
│       └── admin-script.js
├── includes/
│   ├── ai/
│   │   ├── interface-ai-provider.php
│   │   └── class-phi3-connector.php
│   ├── agents/
│   │   ├── interface-agent.php
│   │   ├── class-planner-agent.php
│   │   ├── class-designer-agent.php
│   │   ├── class-developer-agent.php
│   │   ├── class-tester-agent.php
│   │   └── class-self-healing-agent.php
│   ├── builders/
│   │   ├── class-page-builder.php
│   │   └── class-block-builder.php
│   ├── export/
│   │   ├── class-code-exporter.php
│   │   └── class-zip-exporter.php
│   ├── logs/
│   │   └── class-logger.php
│   ├── class-activator.php
│   ├── class-ajax-handler.php
│   ├── class-deactivator.php
│   ├── class-i18n.php
│   ├── class-loader.php
│   ├── class-main.php
│   ├── class-rest-api.php
│   └── class-settings.php
├── templates/
│   └── admin-page.php
├── composer.json
├── package.json
├── readme.txt
├── uninstall.php
└── wp-ai-agent-plugin.php
```

## REST API Endpoints

### Generate Code

```http
POST /wp-json/wp-ai-agent/v1/generate
Content-Type: application/json

{
    "prompt": "Create a contact form plugin",
    "model": "phi3",
    "mode": "full"
}
```

### Get Status

```http
GET /wp-json/wp-ai-agent/v1/status
```

### Export Code

```http
POST /wp-json/wp-ai-agent/v1/export
Content-Type: application/json

{
    "code": "<?php echo 'Hello';",
    "file_type": "php"
}
```

### Get Logs

```http
GET /wp-json/wp-ai-agent/v1/logs?limit=50&level=info
```

### Test Connection

```http
GET /wp-json/wp-ai-agent/v1/test-connection
```

## Usage Example

### Basic Request

Navigate to **AI Agent > Dashboard** and enter:

```
Build me a WordPress plugin that adds a custom portfolio post type 
with a shortcode that displays portfolio items in a responsive grid 
with a filter by category.
```

The AI agents will:
1. Analyze the requirements
2. Design the architecture
3. Generate the code
4. Test for errors
5. Fix any issues found

## Troubleshooting

### Ollama Connection Failed

1. Ensure Ollama is running: `ollama serve`
2. Check the API URL in settings (default: http://localhost:11434)
3. Verify the model is installed: `ollama list`

### Code Generation Slow

- Phi-3 Medium is larger and slower than Phi-3 Mini
- Consider using a smaller model variant
- Increase timeout in settings

### Memory Issues

- Reduce max_tokens in configuration
- Use Phi-3 Mini for simpler tasks
- Ensure adequate server RAM (minimum 8GB recommended)

## License

GPL-2.0+

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Run tests and code standards checks
5. Submit a pull request

## Support

For issues and feature requests, please open an issue on GitHub.

## Credits

- Built with [Ollama](https://ollama.ai) and Phi-3 model
- Follows WordPress Coding Standards
- Developed for the WordPress community
