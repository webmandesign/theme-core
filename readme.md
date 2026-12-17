# WebMan Design Block Theme Core

Provides set of helpful PHP functionality for WordPress block themes.


## How To

1. Use [Composer VCS](https://getcomposer.org/doc/05-repositories.md#vcs) to install the package into your theme. It will be installed into `vendor/webmandesign/theme-core/` folder in your theme root.
2. Use [PSR-4 PHP autoloader](https://www.php-fig.org/psr/psr-4/) to load the Theme Core code.
3. Make sure to extend the `Abstract_Theme` abstract component class in your theme: create a `includes/Theme.php` file.
4. Make sure to provide these methods in your class extension:
	- `setup_core()` - sets up the Theme Core code; use `add_theme_support( 'WebManDesign/Theme_Core', array(...) );`,
	- `load()` - loads your custom theme component classes.

### Example

This is a minimal setup example, presuming:
- your theme namespace is `My_Example_Theme`,
- the Theme Core is installed in `vendor/webmandesign/theme-core/` folder,
- you are using the default Theme Core setup,
- you are loading your theme components from `includes/` folder,
- you are using PSR-4 autoloader via Composer.

`includes/Theme.php` file content:
```php
<?php // includes/Theme.php

namespace My_Example_Theme;

use WebManDesign\Theme\Abstract_Theme;

class Theme extends Abstract_Theme {

	public static function setup_core() {} 

	public static function load() {
		$components = array_map( 'basename', array_filter(
			glob( get_template_directory() . '/includes/theme/*' ),
			'is_dir'
		) );

		foreach ( $components as $component ) {
			$callable_init = __NAMESPACE__ . "\\{$component}\\Component::init";

			if ( is_callable( $callable_init ) ) {
				call_user_func( $callable_init );
			}
		}
	}
}
```

`functions.php` file content:
```php
<?php // functions.php

namespace My_Example_Theme;

require_once get_template_directory() . '/vendor/autoload.php';
Theme::init();
```


## Requirements

- **WordPress 7.1**
- **PHP 8.0**


## License

Build by [WebMan Design, Oliver Juhas](https://www.webmandesign.eu/), licensed under [GPL-3.0-or-later](https://www.gnu.org/licenses/gpl-3.0.en.html).
