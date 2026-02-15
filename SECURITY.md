# Security Policy

## Supported Versions

We release patches for security vulnerabilities. Which versions are eligible for receiving such patches depends on the CVSS v3.0 Rating:

| Version | Supported          |
| ------- | ------------------ |
| 1.x     | :white_check_mark: |

## Reporting a Vulnerability

If you discover a security vulnerability within Laravel Toastify, please send an email to [your.email@example.com]. All security vulnerabilities will be promptly addressed.

Please do not open public issues for security vulnerabilities.

### What to Include

When reporting a security issue, please include:

- Type of vulnerability
- Full description of the issue
- Steps to reproduce
- Potential impact
- Any suggested fixes (if available)

### Response Timeline

- **Initial Response**: Within 48 hours
- **Status Update**: Within 7 days
- **Fix Release**: Depends on severity and complexity

We appreciate your efforts to responsibly disclose your findings and will make every effort to acknowledge your contributions.

## Security Best Practices

When using Laravel Toastify:

1. Always validate and sanitize user input before displaying in toasts
2. Be careful with HTML content in toast messages
3. Keep the package updated to the latest version
4. Review the CHANGELOG for security-related updates
5. Use CSP (Content Security Policy) headers appropriately

## Disclosure Policy

When a security issue is reported:

1. We will confirm the vulnerability
2. We will develop a fix
3. We will release a patch
4. We will publicly disclose the issue (with credit to the reporter if desired)

Thank you for helping keep Laravel Toastify secure!
