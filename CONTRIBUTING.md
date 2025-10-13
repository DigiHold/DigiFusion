# Contributing to DigiFusion

Thank you for your interest in contributing to DigiFusion! We appreciate your support and welcome contributions from the community.

## Table of Contents

-   [Code of Conduct](#code-of-conduct)
-   [How Can I Contribute?](#how-can-i-contribute)
-   [Getting Started](#getting-started)
-   [Development Workflow](#development-workflow)
-   [Coding Standards](#coding-standards)
-   [Submitting Pull Requests](#submitting-pull-requests)
-   [Reporting Bugs](#reporting-bugs)
-   [Suggesting Enhancements](#suggesting-enhancements)

## Code of Conduct

By participating in this project, you agree to maintain a respectful and inclusive environment for everyone. Please be kind and courteous in all interactions.

## How Can I Contribute?

There are many ways to contribute to DigiFusion:

-   **Report bugs** - Help us identify and fix issues
-   **Suggest enhancements** - Share ideas for new features or improvements
-   **Improve documentation** - Help make our docs clearer and more comprehensive
-   **Submit pull requests** - Contribute code, features, or design improvements
-   **Create templates** - Design new page templates or layouts
-   **Test releases** - Try out beta versions and provide feedback
-   **Translate** - Help make DigiFusion available in more languages
-   **Improve performance** - Optimize code for better speed

## Getting Started

### Prerequisites

Before contributing, ensure you have:

-   WordPress 6.0 or higher installed locally
-   PHP 7.4 or higher
-   Basic understanding of WordPress theme development
-   Familiarity with Git and GitHub
-   Understanding of Underscores theme structure (DigiFusion is based on Underscores)

### Setting Up Development Environment

1. Fork the repository on GitHub
2. Clone your fork locally:
    ```bash
    git clone https://github.com/your-username/digifusion.git
    cd digifusion
    ```
3. Create a symlink in your WordPress themes directory:
    ```bash
    ln -s /path/to/digifusion /path/to/wordpress/wp-content/themes/digifusion
    ```
4. Activate the theme in your WordPress admin panel
5. Enable WP_DEBUG in your wp-config.php for development:
    ```php
    define('WP_DEBUG', true);
    define('WP_DEBUG_LOG', true);
    define('WP_DEBUG_DISPLAY', false);
    ```

## Development Workflow

1. **Create a new branch** for your feature or bugfix:

    ```bash
    git checkout -b feature/your-feature-name
    ```

    or

    ```bash
    git checkout -b fix/bug-description
    ```

2. **Make your changes** following our coding standards

3. **Test thoroughly**:

    - Test in multiple browsers
    - Test responsive design on various screen sizes
    - Test with WooCommerce if applicable
    - Test with common plugins
    - Check for PHP errors and warnings

4. **Commit your changes** with clear, descriptive commit messages:

    ```bash
    git commit -m "Add: New custom header option"
    ```

5. **Push to your fork**:

    ```bash
    git push origin feature/your-feature-name
    ```

6. **Submit a pull request** to the main repository

## Coding Standards

### WordPress Standards

DigiFusion follows WordPress coding standards:

-   [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/)
-   [WordPress HTML Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/html/)
-   [WordPress CSS Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/css/)
-   [WordPress JavaScript Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/javascript/)

### Theme-Specific Guidelines

-   Follow the Underscores theme structure and conventions
-   Use WordPress core functions whenever possible
-   Prefix all functions, classes, and variables with `digifusion_`
-   Use proper escaping and sanitization for security
-   Ensure theme is translation-ready (use proper text domains)
-   Maintain backward compatibility when possible
-   Optimize for performance (minimize database queries, optimize assets)
-   Follow accessibility best practices (WCAG 2.1 AA compliance)
-   Use semantic HTML5 elements
-   Document your code with clear comments

### File Organization

```
digifusion/
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── inc/
│   ├── customizer.php
│   ├── template-tags.php
│   └── ...
├── template-parts/
│   ├── header/
│   ├── footer/
│   ├── content/
│   └── ...
├── languages/
├── functions.php
├── style.css
├── header.php
├── footer.php
├── index.php
└── README.md
```

### Performance Guidelines

-   Minimize HTTP requests
-   Optimize and compress images
-   Use CSS sprites where appropriate
-   Defer non-critical JavaScript
-   Minimize and concatenate CSS/JS files for production
-   Use WordPress's built-in jQuery and libraries when possible
-   Avoid inline styles and scripts

## Submitting Pull Requests

### Before Submitting

-   Ensure your code follows WordPress coding standards
-   Test your changes thoroughly across different browsers
-   Test with WooCommerce if your changes affect e-commerce functionality
-   Update documentation if needed
-   Check for PHP warnings and errors
-   Verify theme passes Theme Check plugin requirements
-   Make sure your branch is up to date with the main branch

### Pull Request Process

1. Fill out the pull request template completely
2. Link any related issues
3. Provide a clear description of what your PR does
4. Include screenshots for visual changes
5. List any breaking changes
6. Note if this affects WooCommerce or other plugin compatibility
7. Be responsive to feedback and requested changes

### PR Title Format

Use clear, descriptive titles with prefixes:

-   `Add:` for new features
-   `Fix:` for bug fixes
-   `Update:` for updates to existing features
-   `Refactor:` for code refactoring
-   `Docs:` for documentation changes
-   `Style:` for styling changes
-   `Perf:` for performance improvements

Example: `Add: Custom color options for site header`

## Reporting Bugs

### Before Reporting

-   Check if the bug has already been reported in [Issues](../../issues)
-   Test with default WordPress themes (Twenty Twenty-Four) to ensure it's DigiFusion-specific
-   Disable all plugins to rule out plugin conflicts
-   Gather information about your environment

### Bug Report Should Include

-   **Description**: Clear description of the bug
-   **Steps to Reproduce**: Numbered steps to reproduce the issue
-   **Expected Behavior**: What should happen
-   **Actual Behavior**: What actually happens
-   **Screenshots**: If applicable
-   **Environment**:
    -   WordPress version
    -   PHP version
    -   Browser and version
    -   DigiFusion version
    -   Active plugins (especially page builders and WooCommerce)
    -   PHP error logs if available

## Suggesting Enhancements

We love feature suggestions! When suggesting an enhancement:

1. Check if it's already been suggested in [Issues](../../issues)
2. Provide a clear use case for the feature
3. Explain how it would benefit DigiFusion users
4. Consider performance implications
5. Include mockups or examples if possible
6. Note if this would be better suited for the Pro version

## Translation Contributions

Help make DigiFusion available in more languages:

1. Download the `.pot` file from the `languages/` directory
2. Use a tool like Poedit to create translations
3. Submit your `.po` and `.mo` files via pull request
4. Ensure all strings are translated
5. Test the translation in WordPress

## Testing Guidelines

When testing DigiFusion:

-   Test on a clean WordPress installation
-   Test with WooCommerce active
-   Test with popular page builders (Elementor, Beaver Builder, etc.)
-   Test RTL language support
-   Test accessibility with screen readers
-   Test on various devices and screen sizes
-   Validate HTML and CSS

## Questions?

If you have questions about contributing, feel free to:

-   Open a [Discussion](../../discussions)
-   Ask in an existing issue
-   Contact the maintainers
-   Visit our [support page](https://digihold.me/support/)

---

Thank you for contributing to DigiFusion! Your efforts help make this theme better for everyone.
