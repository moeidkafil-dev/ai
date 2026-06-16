=== AI Agent Builder ===
Contributors: yourname
Tags: ai, artificial-intelligence, phi-3, ollama, code-generation, website-builder, automation
Requires at least: 6.0
Tested up to: 6.4
Stable tag: 1.0.0
Requires PHP: 8.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A modular WordPress plugin with Phi-3 AI Agent capabilities for automated website design, development, and testing.

== Description ==

**AI Agent Builder** is a powerful WordPress plugin that integrates local AI capabilities using the Phi-3 model through Ollama. It provides an intelligent agent system that can analyze requirements, generate designs, write code, test, and even self-heal bugs.

= Features =

* **Multi-Agent System**: Five specialized AI agents working together:
  - Planner Agent: Analyzes requirements and breaks down tasks
  - Designer Agent: Creates design systems and CSS
  - Developer Agent: Generates PHP, JavaScript, and HTML code
  - Tester Agent: Validates code and detects bugs
  - Self-Healing Agent: Fixes issues and optimizes code

* **Local AI Processing**: Uses Ollama API with Phi-3 model for privacy and speed
* **Code Generation**: Automatically generates WordPress plugins, themes, and custom code
* **Export Options**: Download generated code as files or ZIP archives
* **Real-time Status**: Monitor agent activity and generation progress
* **Activity Logging**: Comprehensive logging system for debugging
* **REST API**: Full REST API support for integrations
* **WordPress Coding Standards**: All generated code follows WPCS

= How It Works =

1. Enter your website or plugin requirements in natural language
2. The AI agents analyze and process your request
3. Review the generated code in real-time
4. Export or apply the code directly to your WordPress installation

= Requirements =

* PHP 8.1 or higher
* WordPress 6.0 or higher
* Ollama running locally with Phi-3 model installed
* cURL extension enabled

= Installation =

1. Upload the plugin files to `/wp-content/plugins/wp-ai-agent-plugin`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Install Ollama from [ollama.ai](https://ollama.ai)
4. Pull the Phi-3 model: `ollama pull phi3`
5. Start Ollama: `ollama serve`
6. Go to AI Agent > Settings to configure the connection
7. Start generating!

= Usage =

1. Navigate to **AI Agent > Dashboard** in WordPress admin
2. Describe what you want to build in the input panel
3. Select the AI model and mode (Full Stack, Design Only, or Development)
4. Click "Generate Website" and wait for the AI to process
5. Review the generated code and export or apply as needed

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/wp-ai-agent-plugin`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Configure Ollama connection in Settings
4. Start using the AI Agent Builder

== Frequently Asked Questions ==

= Do I need an API key? =

No! This plugin uses local AI processing through Ollama, so no external API keys are required.

= What models are supported? =

The plugin supports all Phi-3 variants available in Ollama:
- Phi-3 (standard)
- Phi-3 Mini
- Phi-3 Medium
- Phi-3 Small

= Is my data sent to external servers? =

No, all AI processing happens locally on your server through Ollama.

= Can I use this without Ollama? =

Currently, Ollama is required for the AI functionality. Future versions may support additional providers.

== Screenshots ==

1. Main dashboard with input/output panels
2. Agent status monitoring
3. Settings page with Ollama configuration
4. Activity logs viewer

== Changelog ==

= 1.0.0 =
* Initial release
* Multi-agent AI system implementation
* Phi-3 integration via Ollama
* Code generation and export features
* REST API endpoints
* Activity logging system
* Admin interface with real-time status

== Upgrade Notice ==

= 1.0.0 =
Initial release of AI Agent Builder plugin.

== License ==

This plugin is licensed under GPLv2 or later.

== Credits ==

* Built with [Ollama](https://ollama.ai) and Phi-3 model
* Follows WordPress Coding Standards
* Developed for the WordPress community
