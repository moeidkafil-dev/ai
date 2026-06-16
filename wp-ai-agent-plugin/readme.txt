=== WP AI Agent ===
Contributors: yourname
Tags: ai, phi-3, ollama, website builder, code generation, agent
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A modular WordPress plugin integrating Phi-3 AI Agent for website design, development, and testing.

== Description ==

**WP AI Agent** is a powerful, modular WordPress plugin that integrates the Phi-3 AI model (via Ollama) to assist with website design, development, and testing directly from your WordPress dashboard.

= Features =

* **AI-Powered Code Generation**: Generate PHP, HTML, CSS, and JavaScript code using the Phi-3 model.
* **Multi-Agent System**: Utilizes specialized agents (Planner, Designer, Developer, Tester, Self-Healing) for complex tasks.
* **Local AI Integration**: Connects to a locally running Ollama instance for privacy and speed.
* **Page & Block Building**: Create WordPress pages and Gutenberg blocks programmatically.
* **Export Capabilities**: Export generated code as ZIP files or deploy directly.
* **Comprehensive Logging**: Detailed logging system for debugging and monitoring.
* **REST API**: Full REST API support for external integrations.
* **WordPress Coding Standards**: Fully compliant with WordPress coding standards.

= How It Works =

1. Install and activate the plugin.
2. Ensure Ollama is running locally with the Phi-3 model.
3. Navigate to the AI Builder page in your WordPress admin.
4. Describe your website or feature request.
5. The AI agents collaborate to generate, test, and refine the code.
6. Apply the code or export it for use elsewhere.

= Requirements =

* WordPress 6.0 or higher
* PHP 8.1 or higher
* Ollama installed and running locally with the Phi-3 model

== Installation ==

1. Upload the `wp-ai-agent-plugin` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Install Ollama and pull the Phi-3 model: `ollama pull phi3`
4. Configure the plugin settings if your Ollama instance is not on the default port.

== Frequently Asked Questions ==

= Does this require an internet connection? =
No, if you are running Ollama locally, all AI processing happens on your server.

= Is my data secure? =
Yes, since the AI model runs locally, your prompts and generated code never leave your server.

= Can I use other models? =
Currently, the plugin is optimized for Phi-3, but the architecture supports adding other Ollama models.

== Changelog ==

= 1.0.0 =
* Initial release
* Phi-3 integration via Ollama
* Multi-agent pipeline (Planner, Designer, Developer, Tester, Self-Healing)
* REST API and Admin Interface
* Export functionality
* Comprehensive logging

== Upgrade Notice ==

= 1.0.0 =
Initial release of WP AI Agent.
