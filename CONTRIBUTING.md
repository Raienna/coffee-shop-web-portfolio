# Contributing to Coffee Shop Order System

Thank you for considering contributing to our Coffee Shop Order System! We welcome contributions from the community and are pleased to have you join us.

## Table of Contents

- [Code of Conduct](#code-of-conduct)
- [Getting Started](#getting-started)
- [How to Contribute](#how-to-contr- **Approval**: Once approved, maintainers will merge

## Reporting Issueste)
- [Development Guidelines](#development-guidelines)
- [Submitting Changes](#submitting-changes)
- [Reporting Issues](#reporting-issues)
- [Feature Requests](#feature-requests)

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code. Please be respectful and constructive in all interactions.

### Our Standards

- Using welcoming and inclusive language
- Being respectful of differing viewpoints and experiences
- Gracefully accepting constructive criticism
- Focusing on what is best for the community
- Showing empathy towards other community members

## Getting Started

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js 16+ and npm
- MySQL 8.0+ or PostgreSQL 13+
- Git

### Development Setup

1. **Fork the repository**
   ```bash
   # Click 'Fork' on GitHub, then:
   git clone https://github.com/YOUR-USERNAME/CoffeShop.git
   cd CoffeShop
   ```

2. **Set up development environment**
   ```bash
   # Install dependencies
   composer install
   npm install
   
   # Setup environment
   cp .env.example .env
   php artisan key:generate
   
   # Database setup
   php artisan migrate --seed
   php artisan storage:link
   
   # Build assets
   npm run dev
   ```

3. **Start development server**
   ```bash
   # Option 1: Laravel Sail (recommended)
   ./vendor/bin/sail up -d
   
   # Option 2: Built-in server
   php artisan serve
   ```

## How to Contribute

### Types of Contributions

We welcome several types of contributions:

- **Bug Fixes** - Fix existing issues
- **New Features** - Add new functionality
- **Documentation** - Improve docs, README, comments
- **UI/UX** - Enhance user interface and experience
- **Refactoring** - Code improvements without changing functionality
- **Tests** - Add or improve test coverage
- **Translations** - Add support for new languages

### Contribution Workflow

1. **Find or create an issue**
   - Check [existing issues](https://github.com/adomurtado/CoffeShop/issues)
   - Create new issue for bugs or feature requests
   - Comment on issue to indicate you're working on it

2. **Create a feature branch**
   ```bash
   git checkout -b feature/your-feature-name
   # or
   git checkout -b bugfix/issue-description
   ```

3. **Make your changes**
   - Follow coding standards
   - Write or update tests
   - Update documentation if needed

4. **Test your changes**
   ```bash
   # Run tests
   php artisan test
   
   # Check code style
   ./vendor/bin/pint
   
   # Static analysis
   ./vendor/bin/phpstan analyse
   ```

5. **Commit and push**
   ```bash
   git add .
   git commit -m "feat: add new feature description"
   git push origin feature/your-feature-name
   ```

6. **Create Pull Request**
   - Use the PR template
   - Reference related issues
   - Provide clear description of changes

## Development Guidelines

### Coding Standards

We follow **PSR-12** coding standards and **Laravel best practices**.

#### PHP Code Style
```php
<?php

namespace App\Http\Controllers\Admin;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(): View
    {
        $menus = Menu::with(['category', 'options'])
            ->latest()
            ->paginate(15);

        return view('admin.menus.index', compact('menus'));
    }
}
```

#### Blade Templates
```blade
{{-- Use semantic HTML and Tailwind classes --}}
<div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-6">
    <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">
        {{ $title }}
    </h2>
    
    @foreach ($items as $item)
        <div class="border-b last:border-b-0 py-3">
            {{ $item->name }}
        </div>
    @endforeach
</div>
```

#### JavaScript (Alpine.js)
```javascript
// Use Alpine.js for reactive components
function menuFilter() {
    return {
        search: '',
        category: '',
        
        get filteredItems() {
            return this.items.filter(item => {
                return item.name.toLowerCase().includes(this.search.toLowerCase());
            });
        }
    }
}
```

### Database Guidelines

#### Migrations
```php
// Use descriptive names and proper foreign keys
Schema::create('menu_options', function (Blueprint $table) {
    $table->id();
    $table->foreignId('menu_id')->constrained()->onDelete('cascade');
    $table->string('name');
    $table->integer('additional_price')->default(0);
    $table->enum('option_type', ['size', 'sugar', 'ice', 'extra']);
    $table->timestamps();
    
    $table->index(['menu_id', 'option_type']);
});
```

#### Models
```php
class Menu extends Model
{
    use HasFactory, HasUuid;
    
    protected $fillable = [
        'name', 'description', 'price', 'image', 'available', 'category_id'
    ];
    
    protected $casts = [
        'available' => 'boolean',
        'price' => 'integer',
    ];
    
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
    
    public function options(): HasMany
    {
        return $this->hasMany(MenuOption::class);
    }
}
```

### Testing Guidelines

Write tests for all new features and bug fixes:

```php
class MenuTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_user_can_view_menu_list(): void
    {
        $menus = Menu::factory(5)->create();
        
        $response = $this->get(route('user.products.index'));
        
        $response->assertStatus(200);
        $response->assertViewHas('menus');
    }
    
    public function test_admin_can_create_menu(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        
        $menuData = [
            'name' => 'Test Coffee',
            'price' => 25000,
            'category_id' => Category::factory()->create()->id,
        ];
        
        $response = $this->actingAs($admin)
            ->post(route('admin.products.store'), $menuData);
            
        $response->assertRedirect();
        $this->assertDatabaseHas('menus', ['name' => 'Test Coffee']);
    }
}
```

### Git Commit Guidelines

We use [Conventional Commits](https://www.conventionalcommits.org/) format:

```
type(scope): description

[optional body]

[optional footer]
```

#### Types:
- `feat:` - New feature
- `fix:` - Bug fix
- `docs:` - Documentation changes
- `style:` - Formatting, missing semicolons, etc.
- `refactor:` - Code change that neither fixes a bug nor adds a feature
- `test:` - Adding tests
- `chore:` - Updating build tasks, package manager configs, etc.

#### Examples:
```bash
feat(orders): add real-time order status updates
fix(cart): resolve quantity calculation issue
docs(readme): update installation instructions
style(admin): improve dashboard responsive design
test(menu): add comprehensive menu CRUD tests
```

## Submitting Changes

### Pull Request Process

1. **PR Title**: Use conventional commit format
   ```
   feat(kitchen): add order filtering by status
   ```

2. **PR Description**: Use the template and include:
   - What changes were made
   - Why the changes were necessary
   - How to test the changes
   - Screenshots for UI changes
   - Related issue numbers

3. **PR Checklist**:
   - [ ] Tests pass (`php artisan test`)
   - [ ] Code follows PSR-12 standards
   - [ ] Documentation updated if needed
   - [ ] No breaking changes (or clearly documented)
   - [ ] Related issue linked

### Review Process

1. **Automated Checks**: CI/CD will run tests and checks
2. **Code Review**: Maintainers will review your code
3. **Feedback**: Address any requested changes
4. **Approval**: Once approved, maintainers will merge

## 🐛 Reporting Issues

### Bug Reports

Use the bug report template and include:

- **Laravel Version**: `php artisan --version`
- **PHP Version**: `php --version`
- **Operating System**: Ubuntu 22.04, macOS 13, etc.
- **Steps to Reproduce**: Clear, numbered steps
- **Expected Behavior**: What should happen
- **Actual Behavior**: What actually happens
- **Screenshots**: If applicable
- **Error Messages**: Full error text

### Security Issues

**Do not** report security vulnerabilities in public issues. Instead:

1. Email: security@example.com
2. Include detailed description
3. Allow time for fix before disclosure

## Feature Requests

Use the feature request template and include:

- **Problem**: What problem does this solve?
- **Solution**: Describe your proposed solution
- **Alternatives**: Other solutions you considered
- **Additional Context**: Screenshots, mockups, etc.

## Getting Help

- **Documentation**: Check [docs/](docs/) directory
- **Discussions**: [GitHub Discussions](https://github.com/adomurtado/CoffeShop/discussions)
- **Issues**: [GitHub Issues](https://github.com/adomurtado/CoffeShop/issues)
- **Discord**: [Community Discord](#) (if available)

## Recognition

Contributors will be recognized in:
- [Contributors section](README.md#contributors)
- Release notes
- Project documentation

## License

By contributing, you agree that your contributions will be licensed under the same [MIT License](LICENSE) that covers the project.

---

**Happy Contributing!**

Thank you for helping make Coffee Shop Order System better for everyone!