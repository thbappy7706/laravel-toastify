# Laravel Toastify - Package Structure

## 📁 Directory Structure

```
laravel-toastify/
├── .github/
│   └── workflows/
│       └── tests.yml              # GitHub Actions CI/CD
├── config/
│   └── toastify.php               # Configuration file
├── examples/
│   ├── ExampleController.php      # Controller usage examples
│   ├── ToastExample.php           # Livewire component examples
│   └── toast-example.blade.php   # Demo Blade view
├── resources/
│   ├── css/
│   │   └── toastify.css          # All styles & animations
│   ├── js/
│   │   └── toastify.js           # JavaScript functionality
│   └── views/
│       ├── livewire/
│       │   └── container.blade.php   # Livewire container
│       └── container.blade.php       # Static Blade container
├── src/
│   ├── Facades/
│   │   └── Toastify.php          # Laravel Facade
│   ├── Livewire/
│   │   └── ToastContainer.php    # Livewire component
│   ├── Toastify.php              # Main class
│   └── ToastifyServiceProvider.php # Service provider
├── tests/
│   ├── TestCase.php              # Base test class
│   └── ToastifyTest.php          # Unit tests
├── .gitattributes                # Git attributes
├── .gitignore                    # Git ignore rules
├── CHANGELOG.md                  # Version history
├── composer.json                 # Composer configuration
├── CONTRIBUTING.md               # Contribution guidelines
├── demo.html                     # Standalone demo
├── install.sh                    # Quick install script
├── LICENSE.md                    # MIT License
├── phpunit.xml                   # PHPUnit configuration
├── PUBLISHING_GUIDE.md           # Publishing instructions
├── README.md                     # Main documentation
└── SECURITY.md                   # Security policy
```

## 📝 File Descriptions

### Core Package Files

#### `src/ToastifyServiceProvider.php`
- Registers the package with Laravel
- Publishes config, views, and assets
- Registers Livewire component
- Sets up Blade directives

#### `src/Toastify.php`
- Main class for creating toasts
- Methods: `success()`, `error()`, `warning()`, `info()`, `default()`
- Manages toast queue
- Handles session storage for redirects

#### `src/Facades/Toastify.php`
- Laravel Facade for easy access
- Provides static methods

#### `src/Livewire/ToastContainer.php`
- Livewire component for real-time updates
- Handles toast lifecycle
- Event listeners for adding/removing toasts

### Frontend Files

#### `resources/css/toastify.css`
- Complete styling for all toast types
- 4 animation types (Bounce, Slide, Zoom, Flip)
- 6 position variants
- Progress bar animations
- Responsive design
- Theme variations (Light, Dark, Colored)
- RTL support

#### `resources/js/toastify.js`
- Toast lifecycle management
- Drag-to-dismiss functionality
- Auto-close with pause/resume
- Progress bar animation
- Event handling
- DOM manipulation

#### `resources/views/livewire/container.blade.php`
- Livewire container template
- Dynamic toast rendering
- Wire directives for reactivity

#### `resources/views/container.blade.php`
- Static Blade container
- Session-based toast display
- For non-Livewire pages

### Configuration

#### `config/toastify.php`
- Default position
- Default animation
- Auto-close duration
- Progress bar visibility
- Pause behaviors
- Drag settings
- Theme configuration
- RTL support

### Documentation

#### `README.md`
- Installation instructions
- Usage examples
- Configuration guide
- API reference
- Feature list

#### `PUBLISHING_GUIDE.md`
- Step-by-step Packagist publishing
- GitHub setup
- Versioning guidelines
- Maintenance tips

#### `CONTRIBUTING.md`
- How to contribute
- Code standards
- Pull request process
- Bug reporting

#### `CHANGELOG.md`
- Version history
- Feature additions
- Bug fixes
- Breaking changes

#### `SECURITY.md`
- Security policy
- Vulnerability reporting
- Supported versions

### Testing

#### `tests/TestCase.php`
- Base test class
- Test environment setup
- Package loading

#### `tests/ToastifyTest.php`
- Unit tests for core functionality
- Toast creation tests
- Configuration tests

#### `phpunit.xml`
- PHPUnit configuration
- Test suites
- Coverage settings

### CI/CD

#### `.github/workflows/tests.yml`
- GitHub Actions workflow
- Automated testing
- Multiple PHP/Laravel versions
- Dependency matrix

### Package Configuration

#### `composer.json`
- Package metadata
- Dependencies
- Autoloading
- Scripts
- Laravel auto-discovery

#### `.gitignore`
- Excluded files
- Vendor directory
- IDE configs

#### `.gitattributes`
- Export excludes
- Line ending normalization

### Demos & Examples

#### `demo.html`
- Standalone HTML demo
- Interactive examples
- No Laravel required
- Test all features

#### `examples/`
- Real-world usage examples
- Controller examples
- Livewire component examples
- Blade view examples

#### `install.sh`
- Quick installation script
- Automated setup
- Interactive prompts

## 🎯 Key Features Implementation

### Animation System
**Location:** `resources/css/toastify.css`
- Bounce: Lines 152-306
- Slide: Lines 380-478
- Zoom: Lines 308-328
- Flip: Lines 330-378

### Drag to Dismiss
**Location:** `resources/js/toastify.js`
- Implementation: Lines 57-135
- Touch & mouse events
- Threshold-based dismissal

### Auto-close with Pause
**Location:** `resources/js/toastify.js`
- Timer management: Lines 137-160
- Pause/resume: Lines 162-198

### Progress Bar
**Location:** `resources/css/toastify.css`
- Animation: Lines 565-579
- Styling: Lines 543-593

### Livewire Integration
**Location:** `src/Livewire/ToastContainer.php`
- Event listeners
- Real-time updates
- State management

## 📦 Published Assets

When users install the package:

### Config
- Published to: `config/toastify.php`
- Command: `vendor:publish --tag=toastify-config`

### Assets
- CSS: `public/vendor/toastify/css/toastify.css`
- JS: `public/vendor/toastify/js/toastify.js`
- Command: `vendor:publish --tag=toastify-assets`

### Views (Optional)
- Published to: `resources/views/vendor/toastify/`
- Command: `vendor:publish --tag=toastify-views`

## 🔧 Customization Points

Users can customize:
1. **CSS** - Override variables or styles
2. **Views** - Publish and modify Blade templates
3. **Config** - Change defaults
4. **JavaScript** - Extend functionality

## 📊 Code Statistics

- **PHP Files:** 5
- **Blade Views:** 3
- **CSS Lines:** ~600
- **JavaScript Lines:** ~300
- **Test Files:** 2
- **Documentation Files:** 6
- **Examples:** 3

## 🚀 Package Size

- **Source Code:** ~50 KB
- **CSS:** ~15 KB
- **JavaScript:** ~8 KB
- **Total (minified):** ~23 KB

## 🎨 Supported Features

- ✅ Multiple animation types
- ✅ All position variants
- ✅ Toast type icons
- ✅ Progress bar
- ✅ Drag to dismiss
- ✅ Pause on hover
- ✅ Auto-close
- ✅ RTL support
- ✅ Multiple themes
- ✅ Stackable toasts
- ✅ Livewire integration
- ✅ Responsive design

## 📱 Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- iOS Safari
- Chrome Mobile

## 🔄 Compatibility

- PHP: 8.1, 8.2, 8.3
- Laravel: 10.x, 11.x
- Livewire: 3.x

---

This structure ensures:
- Easy maintenance
- Clear organization
- Extensibility
- Standard Laravel package conventions
- Complete documentation
