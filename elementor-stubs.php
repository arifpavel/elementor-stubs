<?php
/**
 * Generated stub declarations for Elementor.
 * https://elementor.com
 * https://github.com/arifpavel/elementor-stubs
 */

namespace Elementor;

/**
 * Elementor autoloader.
 *
 * Elementor autoloader handler class is responsible for loading the different
 * classes needed to run the plugin.
 *
 * @since 1.6.0
 */
class Autoloader
{
    /**
     * Classes map.
     *
     * Maps Elementor classes to file names.
     *
     * @since 1.6.0
     * @access private
     * @static
     *
     * @var array Classes used by elementor.
     */
    private static $classes_map;
    /**
     * Classes aliases.
     *
     * Maps Elementor classes to aliases.
     *
     * @since 1.6.0
     * @access private
     * @static
     *
     * @var array Classes aliases.
     */
    private static $classes_aliases;
    /**
     * Default path for autoloader.
     *
     * @var string
     */
    private static $default_path;
    /**
     * Default namespace for autoloader.
     *
     * @var string
     */
    private static $default_namespace;
    /**
     * Run autoloader.
     *
     * Register a function as `__autoload()` implementation.
     *
     * @param string $default_path
     * @param string $default_namespace
     *
     * @since 1.6.0
     * @access public
     * @static
     */
    public static function run($default_path = '', $default_namespace = '')
    {
    }
    /**
     * Get classes aliases.
     *
     * Retrieve the classes aliases names.
     *
     * @since 1.6.0
     * @access public
     * @static
     *
     * @return array Classes aliases.
     */
    public static function get_classes_aliases()
    {
    }
    public static function get_classes_map()
    {
    }
    private static function init_classes_map()
    {
    }
    /**
     * Normalize Class Name
     *
     * Used to convert control names to class names.
     *
     * @param string $string
     * @param string $delimiter
     *
     * @return mixed
     */
    private static function normalize_class_name($string, $delimiter = ' ')
    {
    }
    /**
     * Init classes aliases.
     *
     * When Elementor classes renamed or moved to different folders, developers
     * can still use the old names by setting an alias.
     *
     * While in deprecation period both classes will work. When the deprecation
     * period ends, the alies should be removed from the list of aliases.
     *
     * Usage:
     *
     *  self::$classes_aliases = [
     *    'Namespace\OldClassName' => [
     *      'replacement' => 'Namespace\NewClassName',
     *      'version' => '3.0.0',
     *    ],
     *    'Namespace\OldModule\ClassName' => [
     *      'replacement' => 'Namespace\NewModule\ClassName',
     *      'version' => '3.5.0',
     *    ],
     *  ];
     *
     * @access private
     * @static
     *
     * @return void
     */
    private static function init_classes_aliases()
    {
    }
    /**
     * Load class.
     *
     * For a given class name, require the class file.
     *
     * @since 1.6.0
     * @access private
     * @static
     *
     * @param string $relative_class_name Class name.
     */
    private static function load_class($relative_class_name)
    {
    }
    /**
     * Autoload.
     *
     * For a given class, check if it exist and load it.
     *
     * @since 1.6.0
     * @access private
     * @static
     *
     * @param string $class Class name.
     */
    private static function autoload($class)
    {
    }
}
/**
 * Elementor sub controls stack.
 *
 * An abstract class that can be used to divide a large ControlsStack into small parts.
 *
 * @abstract
 */
abstract class Sub_Controls_Stack
{
    /**
     * @var Controls_Stack
     */
    protected $parent;
    /**
     * Get self ID.
     *
     * Retrieve the self ID.
     *
     * @access public
     * @abstract
     */
    public abstract function get_id();
    /**
     * Get self title.
     *
     * Retrieve the self title.
     *
     * @access public
     * @abstract
     */
    public abstract function get_title();
    /**
     * Constructor.
     *
     * Initializing the base class by setting parent stack.
     *
     * @access public
     * @param Controls_Stack $element_parent
     */
    public function __construct($element_parent)
    {
    }
    /**
     * Get control ID.
     *
     * Retrieve the control ID. Note that the sub controls stack may have a special prefix
     * to distinguish them from regular controls, and from controls in other
     * sub stack.
     *
     * By default do nothing, and return the original id.
     *
     * @access protected
     *
     * @param string $control_base_id Control base ID.
     *
     * @return string Control ID.
     */
    protected function get_control_id($control_base_id)
    {
    }
    /**
     * Add new control.
     *
     * Register a single control to allow the user to set/update data.
     *
     * @access public
     *
     * @param string $id   Control ID.
     * @param array  $args Control arguments.
     * @param array  $options
     *
     * @return bool True if added, False otherwise.
     */
    public function add_control($id, $args, $options = [])
    {
    }
    /**
     * Update control.
     *
     * Change the value of an existing control.
     *
     * @access public
     *
     * @param string $id      Control ID.
     * @param array  $args    Control arguments. Only the new fields you want to update.
     * @param array  $options Optional. Some additional options.
     */
    public function update_control($id, $args, array $options = [])
    {
    }
    /**
     * Remove control.
     *
     * Unregister an existing control.
     *
     * @access public
     *
     * @param string $id Control ID.
     */
    public function remove_control($id)
    {
    }
    /**
     * Add new group control.
     *
     * Register a set of related controls grouped together as a single unified
     * control.
     *
     * @access public
     *
     * @param string $group_name Group control name.
     * @param array  $args       Group control arguments. Default is an empty array.
     * @param array  $options
     */
    public function add_group_control($group_name, $args, $options = [])
    {
    }
    /**
     * Add new responsive control.
     *
     * Register a set of controls to allow editing based on user screen size.
     *
     * @access public
     *
     * @param string $id   Responsive control ID.
     * @param array  $args Responsive control arguments.
     * @param array  $options
     */
    public function add_responsive_control($id, $args, $options = [])
    {
    }
    /**
     * Update responsive control.
     *
     * Change the value of an existing responsive control.
     *
     * @access public
     *
     * @param string $id   Responsive control ID.
     * @param array  $args Responsive control arguments.
     */
    public function update_responsive_control($id, $args)
    {
    }
    /**
     * Remove responsive control.
     *
     * Unregister an existing responsive control.
     *
     * @access public
     *
     * @param string $id Responsive control ID.
     */
    public function remove_responsive_control($id)
    {
    }
    /**
     * Start controls section.
     *
     * Used to add a new section of controls to the stack.
     *
     * @access public
     *
     * @param string $id   Section ID.
     * @param array  $args Section arguments.
     */
    public function start_controls_section($id, $args = [])
    {
    }
    /**
     * End controls section.
     *
     * Used to close an existing open controls section.
     *
     * @access public
     */
    public function end_controls_section()
    {
    }
    /**
     * Start controls tabs.
     *
     * Used to add a new set of tabs inside a section.
     *
     * @access public
     *
     * @param string $id Control ID.
     */
    public function start_controls_tabs($id)
    {
    }
    public function start_controls_tab($id, $args)
    {
    }
    /**
     * End controls tabs.
     *
     * Used to close an existing open controls tabs.
     *
     * @access public
     */
    public function end_controls_tab()
    {
    }
    /**
     * End controls tabs.
     *
     * Used to close an existing open controls tabs.
     *
     * @access public
     */
    public function end_controls_tabs()
    {
    }
}
/**
 * Elementor skin base.
 *
 * An abstract class to register new skins for Elementor widgets. Skins allows
 * you to add new templates, set custom controls and more.
 *
 * To register new skins for your widget use the `add_skin()` method inside the
 * widget's `register_skins()` method.
 *
 * @since 1.0.0
 * @abstract
 */
abstract class Skin_Base extends \Elementor\Sub_Controls_Stack
{
    /**
     * Parent widget.
     *
     * Holds the parent widget of the skin. Default value is null, no parent widget.
     *
     * @access protected
     *
     * @var Widget_Base|null
     */
    protected $parent = null;
    /**
     * Skin base constructor.
     *
     * Initializing the skin base class by setting parent widget and registering
     * controls actions.
     *
     * @since 1.0.0
     * @access public
     * @param Widget_Base $element_parent
     */
    public function __construct(\Elementor\Widget_Base $element_parent)
    {
    }
    /**
     * Render skin.
     *
     * Generates the final HTML on the frontend.
     *
     * @since 1.0.0
     * @access public
     * @abstract
     */
    public abstract function render();
    /**
     * Render element in static mode.
     *
     * If not inherent will call the base render.
     */
    public function render_static()
    {
    }
    /**
     * Determine the render logic.
     */
    public function render_by_mode()
    {
    }
    /**
     * Register skin controls actions.
     *
     * Run on init and used to register new skins to be injected to the widget.
     * This method is used to register new actions that specify the location of
     * the skin in the widget.
     *
     * Example usage:
     * `add_action( 'elementor/element/{widget_id}/{section_id}/before_section_end', [ $this, 'register_controls' ] );`
     *
     * @since 1.0.0
     * @access protected
     */
    protected function _register_controls_actions()
    {
    }
    /**
     * Get skin control ID.
     *
     * Retrieve the skin control ID. Note that skin controls have special prefix
     * to distinguish them from regular controls, and from controls in other
     * skins.
     *
     * @since 1.0.0
     * @access protected
     *
     * @param string $control_base_id Control base ID.
     *
     * @return string Control ID.
     */
    protected function get_control_id($control_base_id)
    {
    }
    /**
     * Get skin settings.
     *
     * Retrieve all the skin settings or, when requested, a specific setting.
     *
     * @since 1.0.0
     * @TODO: rename to get_setting() and create backward compatibility.
     *
     * @access public
     *
     * @param string $control_base_id Control base ID.
     *
     * @return mixed
     */
    public function get_instance_value($control_base_id)
    {
    }
    /**
     * Start skin controls section.
     *
     * Used to add a new section of controls to the skin.
     *
     * @since 1.3.0
     * @access public
     *
     * @param string $id   Section ID.
     * @param array  $args Section arguments.
     */
    public function start_controls_section($id, $args = [])
    {
    }
    /**
     * Add new skin control.
     *
     * Register a single control to the allow the user to set/update skin data.
     *
     * @param string $id   Control ID.
     * @param array  $args Control arguments.
     * @param array  $options
     *
     * @return bool True if skin added, False otherwise.
     * @since 3.0.0 New `$options` parameter added.
     * @access public
     */
    public function add_control($id, $args = [], $options = [])
    {
    }
    /**
     * Update skin control.
     *
     * Change the value of an existing skin control.
     *
     * @since 1.3.0
     * @since 1.8.1 New `$options` parameter added.
     *
     * @access public
     *
     * @param string $id      Control ID.
     * @param array  $args    Control arguments. Only the new fields you want to update.
     * @param array  $options Optional. Some additional options.
     */
    public function update_control($id, $args, array $options = [])
    {
    }
    /**
     * Add new responsive skin control.
     *
     * Register a set of controls to allow editing based on user screen size.
     *
     * @param string $id   Responsive control ID.
     * @param array  $args Responsive control arguments.
     * @param array  $options
     *
     * @since  1.0.5
     * @access public
     */
    public function add_responsive_control($id, $args, $options = [])
    {
    }
    /**
     * Start skin controls tab.
     *
     * Used to add a new tab inside a group of tabs.
     *
     * @since 1.5.0
     * @access public
     *
     * @param string $id   Control ID.
     * @param array  $args Control arguments.
     */
    public function start_controls_tab($id, $args)
    {
    }
    /**
     * Start skin controls tabs.
     *
     * Used to add a new set of tabs inside a section.
     *
     * @since 1.5.0
     * @access public
     *
     * @param string $id Control ID.
     */
    public function start_controls_tabs($id)
    {
    }
    /**
     * Add new group control.
     *
     * Register a set of related controls grouped together as a single unified
     * control.
     *
     * @param string $group_name Group control name.
     * @param array  $args       Group control arguments. Default is an empty array.
     * @param array  $options
     *
     * @since  1.0.0
     * @access public
     */
    public final function add_group_control($group_name, $args = [], $options = [])
    {
    }
    /**
     * Set parent widget.
     *
     * Used to define the parent widget of the skin.
     *
     * @since 1.0.0
     * @access public
     *
     * @param Widget_Base $element_parent Parent widget.
     */
    public function set_parent($element_parent)
    {
    }
}
/**
 * Elementor conditions.
 *
 * Elementor conditions handler class introduce the compare conditions and the
 * check conditions methods.
 *
 * @since 1.0.0
 */
class Conditions
{
    /**
     * Compare conditions.
     *
     * Whether the two values comply the comparison operator.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param mixed  $left_value  First value to compare.
     * @param mixed  $right_value Second value to compare.
     * @param string $operator    Comparison operator.
     *
     * @return bool Whether the two values complies the comparison operator.
     */
    public static function compare($left_value, $right_value, $operator)
    {
    }
    /**
     * Check conditions.
     *
     * Whether the comparison conditions comply.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param array $conditions The conditions to check.
     * @param array $comparison The comparison parameter.
     *
     * @return bool Whether the comparison conditions comply.
     */
    public static function check(array $conditions, array $comparison)
    {
    }
}
/**
 * Elementor base UI control.
 *
 * An abstract class for creating new UI controls in the panel.
 *
 * @abstract
 */
abstract class Base_UI_Control extends \Elementor\Base_Control
{
    /**
     * Get features.
     *
     * Retrieve the list of all the available features.
     *
     * @since 1.5.0
     * @access public
     * @static
     *
     * @return array Features array.
     */
    public static function get_features()
    {
    }
}
/**
 * Elementor alert control.
 *
 * A base control for creating alerts in the Editor panels.
 *
 * @since 3.19.0
 */
class Control_Alert extends \Elementor\Base_UI_Control
{
    /**
     * Get alert control type.
     *
     * Retrieve the control type, in this case `alert`.
     *
     * @since 3.19.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render alert control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 3.19.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get alert control default settings.
     *
     * Retrieve the default settings of the alert control. Used to return the
     * default settings while initializing the alert control.
     *
     * @since 3.19.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor base data control.
 *
 * An abstract class for creating new data controls in the panel.
 *
 * @since 1.5.0
 * @abstract
 */
abstract class Base_Data_Control extends \Elementor\Base_Control
{
    public function __construct()
    {
    }
    /**
     * Get data control default value.
     *
     * Retrieve the default value of the data control. Used to return the default
     * values while initializing the data control.
     *
     * @since 1.5.0
     * @access public
     *
     * @return string Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Get data control value.
     *
     * Retrieve the value of the data control from a specific Controls_Stack settings.
     *
     * @since 1.5.0
     * @access public
     *
     * @param array $control  Control.
     * @param array $settings Element settings.
     *
     * @return mixed Control values.
     */
    public function get_value($control, $settings)
    {
    }
    /**
     * Parse dynamic tags.
     *
     * Iterates through all the controls and renders all the dynamic tags.
     *
     * @since 2.0.0
     * @access public
     *
     * @param string $dynamic_value    The dynamic tag text.
     * @param array  $dynamic_settings The dynamic tag settings.
     *
     * @return string|string[]|mixed A string or an array of strings with the
     *                               return value from each tag callback function.
     */
    public function parse_tags($dynamic_value, $dynamic_settings)
    {
    }
    /**
     * Get data control style value.
     *
     * Retrieve the style of the control. Used when adding CSS rules to the control
     * while extracting CSS from the `selectors` data argument.
     *
     * @since 1.5.0
     * @since 2.3.3 New `$control_data` parameter added.
     * @access public
     *
     * @param string $css_property  CSS property.
     * @param string $control_value Control value.
     * @param array  $control_data Control Data.
     *
     * @return string Control style value.
     */
    public function get_style_value($css_property, $control_value, array $control_data)
    {
    }
    /**
     * Get data control unique ID.
     *
     * Retrieve the unique ID of the control. Used to set a uniq CSS ID for the
     * element.
     *
     * @since 1.5.0
     * @access protected
     *
     * @param string $input_type Input type. Default is 'default'.
     *
     * @return string Unique ID.
     */
    protected function get_control_uid($input_type = 'default')
    {
    }
    /**
     * Safe Print data control unique ID.
     *
     * Retrieve the unique ID of the control. Used to set a unique CSS ID for the
     * element.
     *
     * @access protected
     *
     * @param string $input_type Input type. Default is 'default'.
     */
    protected function print_control_uid($input_type = 'default')
    {
    }
}
/**
 * Elementor animation control.
 *
 * A base control for creating entrance animation control. Displays a select box
 * with the available entrance animation effects @see Control_Animation::get_animations() .
 *
 * @since 1.0.0
 */
class Control_Animation extends \Elementor\Base_Data_Control
{
    /**
     * Get control type.
     *
     * Retrieve the animation control type.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Retrieve default control settings.
     *
     * Get the default settings of the control. Used to return the default
     * settings while initializing the control.
     *
     * @since 2.5.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Get animations list.
     *
     * Retrieve the list of all the available animations.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return array Control type.
     */
    public static function get_animations()
    {
    }
    public static function get_default_animations()
    {
    }
    /**
     * Render animations control template.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    public static function get_assets($setting)
    {
    }
}
abstract class Base_Icon_Font
{
    /**
     * Get Icon type.
     *
     * Retrieve the icon type.
     *
     * @access public
     * @abstract
     */
    public abstract function get_type();
    /**
     * Enqueue Icon scripts and styles.
     *
     * Used to register and enqueue custom scripts and styles used by the Icon.
     *
     * @access public
     */
    public abstract function enqueue();
    public abstract function get_css_prefix();
    public abstract function get_icons();
    public function __construct()
    {
    }
}
/**
 * Elementor control base multiple.
 *
 * An abstract class for creating new controls in the panel that return
 * more than a single value. Each value of the multi-value control will
 * be returned as an item in a `key => value` array.
 *
 * @since 1.0.0
 * @abstract
 */
abstract class Control_Base_Multiple extends \Elementor\Base_Data_Control
{
    /**
     * Get multiple control default value.
     *
     * Retrieve the default value of the multiple control. Used to return the default
     * values while initializing the multiple control.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Get multiple control value.
     *
     * Retrieve the value of the multiple control from a specific Controls_Stack settings.
     *
     * @since 1.0.0
     * @access public
     *
     * @param array $control  Control.
     * @param array $settings Settings.
     *
     * @return mixed Control values.
     */
    public function get_value($control, $settings)
    {
    }
    /**
     * Get multiple control style value.
     *
     * Retrieve the style of the control. Used when adding CSS rules to the control
     * while extracting CSS from the `selectors` data argument.
     *
     * @since 1.0.5
     * @since 2.3.3 New `$control_data` parameter added.
     * @access public
     *
     * @param string $css_property  CSS property.
     * @param array  $control_value Control value.
     * @param array  $control_data Control Data.
     *
     * @return array Control style value.
     */
    public function get_style_value($css_property, $control_value, array $control_data)
    {
    }
}
/**
 * Elementor control base units.
 *
 * An abstract class for creating new unit controls in the panel.
 *
 * @since 1.0.0
 * @abstract
 */
abstract class Control_Base_Units extends \Elementor\Control_Base_Multiple
{
    /**
     * Get units control default value.
     *
     * Retrieve the default value of the units control. Used to return the default
     * values while initializing the units control.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Get units control default settings.
     *
     * Retrieve the default settings of the units control. Used to return the default
     * settings while initializing the units control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Print units control settings.
     *
     * Used to generate the units control template in the editor.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function print_units_template()
    {
    }
    public function get_style_value($css_property, $control_value, array $control_data)
    {
    }
}
/**
 * Elementor box shadow control.
 *
 * A base control for creating box shadows control. Displays input fields for
 * horizontal shadow, vertical shadow, shadow blur, shadow spread and shadow
 * color.
 *
 * @since 1.0.0
 */
class Control_Box_Shadow extends \Elementor\Control_Base_Multiple
{
    /**
     * Get box shadow control type.
     *
     * Retrieve the control type, in this case `box_shadow`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get box shadow control default value.
     *
     * Retrieve the default value of the box shadow control. Used to return the
     * default values while initializing the box shadow control.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Get box shadow control sliders.
     *
     * Retrieve the sliders of the box shadow control. Sliders are used while
     * rendering the control output in the editor.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Control sliders.
     */
    public function get_sliders()
    {
    }
    /**
     * Render box shadow control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor button control.
 *
 * A base control for creating a button control. Displays a button that can
 * trigger an event.
 *
 * @since 1.9.0
 */
class Control_Button extends \Elementor\Base_UI_Control
{
    /**
     * Get button control type.
     *
     * Retrieve the control type, in this case `button`.
     *
     * @since 1.9.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get button control default settings.
     *
     * Retrieve the default settings of the button control. Used to
     * return the default settings while initializing the button
     * control.
     *
     * @since 1.9.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render button control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.9.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor choose control.
 *
 * A base control for creating choose control. Displays radio buttons styled as
 * groups of buttons with icons for each option.
 *
 * @since 1.0.0
 */
class Control_Choose extends \Elementor\Base_Data_Control
{
    /**
     * Get choose control type.
     *
     * Retrieve the control type, in this case `choose`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render choose control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get choose control default settings.
     *
     * Retrieve the default settings of the choose control. Used to return the
     * default settings while initializing the choose control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor Deprecated Notice control.
 *
 * A base control specific for creating Deprecation Notices control.
 * Displays a warning notice in the panel.
 *
 * @since 2.6.0
 */
class Control_Deprecated_Notice extends \Elementor\Base_UI_Control
{
    /**
     * Get deprecated-notice control type.
     *
     * Retrieve the control type, in this case `deprecated_notice`.
     *
     * @since 2.6.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render deprecated notice control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 2.6.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get deprecated-notice control default settings.
     *
     * Retrieve the default settings of the deprecated notice control. Used to return the
     * default settings while initializing the deprecated notice control.
     *
     * @since 2.6.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor dimension control.
 *
 * A base control for creating dimension control. Displays input fields for top,
 * right, bottom, left and the option to link them together.
 *
 * @since 1.0.0
 */
class Control_Dimensions extends \Elementor\Control_Base_Units
{
    /**
     * Get dimensions control type.
     *
     * Retrieve the control type, in this case `dimensions`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get dimensions control default values.
     *
     * Retrieve the default value of the dimensions control. Used to return the
     * default values while initializing the dimensions control.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    public function get_singular_name()
    {
    }
    /**
     * Get dimensions control default settings.
     *
     * Retrieve the default settings of the dimensions control. Used to return the
     * default settings while initializing the dimensions control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    protected function get_dimensions()
    {
    }
    /**
     * Render dimensions control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor divider control.
 *
 * A base control for creating divider control. Displays horizontal line in
 * the panel.
 *
 * @since 2.0.0
 */
class Control_Divider extends \Elementor\Base_UI_Control
{
    /**
     * Get divider control type.
     *
     * Retrieve the control type, in this case `divider`.
     *
     * @since 2.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render divider control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 2.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor exit animation control.
 *
 * A control for creating exit animation. Displays a select box
 * with the available exit animation effects @see Control_Exit_Animation::get_animations() .
 *
 * @since 2.5.0
 */
class Control_Exit_Animation extends \Elementor\Control_Animation
{
    /**
     * Get control type.
     *
     * Retrieve the animation control type.
     *
     * @since 2.5.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get animations list.
     *
     * Retrieve the list of all the available animations.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return array Control type.
     */
    public static function get_animations()
    {
    }
    public static function get_default_animations() : array
    {
    }
    public static function get_assets($setting)
    {
    }
}
/**
 * Elementor font control.
 *
 * A base control for creating font control. Displays font select box. The
 * control allows you to set a list of fonts.
 *
 * @since 1.0.0
 */
class Control_Font extends \Elementor\Base_Data_Control
{
    /**
     * Get font control type.
     *
     * Retrieve the control type, in this case `font`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get font control default settings.
     *
     * Retrieve the default settings of the font control. Used to return the default
     * settings while initializing the font control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render font control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor gap control.
 *
 * A base control for creating a gap control. Displays input fields for two values,
 * row/column, height/width and the option to link them together.
 *
 * @since 3.13.0
 */
class Control_Gaps extends \Elementor\Control_Dimensions
{
    /**
     * Get gap control type.
     *
     * Retrieve the control type, in this case `gap`.
     *
     * @since 3.13.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get gap control default values.
     *
     * Retrieve the default value of the gap control. Used to return the default
     * values while initializing the gap control.
     *
     * @since 3.13.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    public function get_singular_name()
    {
    }
    protected function get_dimensions()
    {
    }
    public function get_value($control, $settings)
    {
    }
    private function should_update_gaps_values($value)
    {
    }
}
/**
 * Elementor border control.
 *
 * A base control for creating border control. Displays input fields to define
 * border type, border width and border color.
 *
 * @since 1.0.0
 */
class Group_Control_Border extends \Elementor\Group_Control_Base
{
    /**
     * Fields.
     *
     * Holds all the border control fields.
     *
     * @since 1.0.0
     * @access protected
     * @static
     *
     * @var array Border control fields.
     */
    protected static $fields;
    /**
     * Get border control type.
     *
     * Retrieve the control type, in this case `border`.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return string Control type.
     */
    public static function get_type()
    {
    }
    /**
     * Init fields.
     *
     * Initialize border control fields.
     *
     * @since 1.2.2
     * @access protected
     *
     * @return array Control fields.
     */
    protected function init_fields()
    {
    }
    /**
     * Get default options.
     *
     * Retrieve the default options of the border control. Used to return the
     * default options while initializing the border control.
     *
     * @since 1.9.0
     * @access protected
     *
     * @return array Default border control options.
     */
    protected function get_default_options()
    {
    }
}
/**
 * Elementor box shadow control.
 *
 * A base control for creating box shadow control. Displays input fields to define
 * the box shadow including the horizontal shadow, vertical shadow, shadow blur,
 * shadow spread, shadow color and the position.
 *
 * @since 1.2.2
 */
class Group_Control_Box_Shadow extends \Elementor\Group_Control_Base
{
    /**
     * Fields.
     *
     * Holds all the box shadow control fields.
     *
     * @since 1.2.2
     * @access protected
     * @static
     *
     * @var array Box shadow control fields.
     */
    protected static $fields;
    /**
     * Get box shadow control type.
     *
     * Retrieve the control type, in this case `box-shadow`.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return string Control type.
     */
    public static function get_type()
    {
    }
    /**
     * Init fields.
     *
     * Initialize box shadow control fields.
     *
     * @since 1.2.2
     * @access protected
     *
     * @return array Control fields.
     */
    protected function init_fields()
    {
    }
    /**
     * Get default options.
     *
     * Retrieve the default options of the box shadow control. Used to return the
     * default options while initializing the box shadow control.
     *
     * @since 1.9.0
     * @access protected
     *
     * @return array Default box shadow control options.
     */
    protected function get_default_options()
    {
    }
}
/**
 * Elementor CSS Filter control.
 *
 * A base control for applying css filters. Displays sliders to define the
 * values of different CSS filters including blur, brightens, contrast,
 * saturation and hue.
 *
 * @since 2.1.0
 */
class Group_Control_Css_Filter extends \Elementor\Group_Control_Base
{
    /**
     * Prepare fields.
     *
     * Process css_filter control fields before adding them to `add_control()`.
     *
     * @since 2.1.0
     * @access protected
     *
     * @var array $fields CSS filter control fields.
     *
     * @return array Processed fields.
     */
    protected static $fields;
    /**
     * Get CSS filter control type.
     *
     * Retrieve the control type, in this case `css-filter`.
     *
     * @since 2.1.0
     * @access public
     * @static
     *
     * @return string Control type.
     */
    public static function get_type()
    {
    }
    /**
     * Init fields.
     *
     * Initialize CSS filter control fields.
     *
     * @since 2.1.0
     * @access protected
     *
     * @return array Control fields.
     */
    protected function init_fields()
    {
    }
    /**
     * Get default options.
     *
     * Retrieve the default options of the CSS filter control. Used to return the
     * default options while initializing the CSS filter control.
     *
     * @since 2.1.0
     * @access protected
     *
     * @return array Default CSS filter control options.
     */
    protected function get_default_options()
    {
    }
}
class Group_Control_Flex_Container extends \Elementor\Group_Control_Base
{
    protected static $fields;
    public static function get_type()
    {
    }
    protected function init_fields()
    {
    }
    protected function get_default_options()
    {
    }
}
class Group_Control_Flex_Item extends \Elementor\Group_Control_Base
{
    protected static $fields;
    public static function get_type()
    {
    }
    protected function init_fields()
    {
    }
    protected function get_default_options()
    {
    }
}
/**
 * Elementor image size control.
 *
 * A base control for creating image size control. Displays input fields to define
 * one of the default image sizes (thumbnail, medium, medium_large, large) or custom
 * image dimensions.
 *
 * @since 1.0.0
 */
class Group_Control_Image_Size extends \Elementor\Group_Control_Base
{
    /**
     * Fields.
     *
     * Holds all the image size control fields.
     *
     * @since 1.2.2
     * @access protected
     * @static
     *
     * @var array Image size control fields.
     */
    protected static $fields;
    /**
     * Get image size control type.
     *
     * Retrieve the control type, in this case `image-size`.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return string Control type.
     */
    public static function get_type()
    {
    }
    /**
     * Get attachment image HTML.
     *
     * Retrieve the attachment image HTML code.
     *
     * Note that some widgets use the same key for the media control that allows
     * the image selection and for the image size control that allows the user
     * to select the image size, in this case the third parameter should be null
     * or the same as the second parameter. But when the widget uses different
     * keys for the media control and the image size control, when calling this
     * method you should pass the keys.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param array  $settings       Control settings.
     * @param string $image_size_key Optional. Settings key for image size.
     *                               Default is `image`.
     * @param string $image_key      Optional. Settings key for image. Default
     *                               is null. If not defined uses image size key
     *                               as the image key.
     *
     * @return string Image HTML.
     */
    public static function get_attachment_image_html($settings, $image_size_key = 'image', $image_key = null)
    {
    }
    /**
     * Safe print attachment image HTML.
     *
     * @uses get_attachment_image_html.
     *
     * @access public
     * @static
     *
     * @param array  $settings       Control settings.
     * @param string $image_size_key Optional. Settings key for image size.
     *                               Default is `image`.
     * @param string $image_key      Optional. Settings key for image. Default
     *                               is null. If not defined uses image size key
     *                               as the image key.
     */
    public static function print_attachment_image_html(array $settings, $image_size_key = 'image', $image_key = null)
    {
    }
    /**
     * Get all image sizes.
     *
     * Retrieve available image sizes with data like `width`, `height` and `crop`.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return array An array of available image sizes.
     */
    public static function get_all_image_sizes()
    {
    }
    /**
     * Get attachment image src.
     *
     * Retrieve the attachment image source URL.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param string $attachment_id  The attachment ID.
     * @param string $image_size_key Settings key for image size.
     * @param array  $settings       Control settings.
     *
     * @return string Attachment image source URL.
     */
    public static function get_attachment_image_src($attachment_id, $image_size_key, array $settings)
    {
    }
    /**
     * Get child default arguments.
     *
     * Retrieve the default arguments for all the child controls for a specific group
     * control.
     *
     * @since 1.2.2
     * @access protected
     *
     * @return array Default arguments for all the child controls.
     */
    protected function get_child_default_args()
    {
    }
    /**
     * Init fields.
     *
     * Initialize image size control fields.
     *
     * @since 1.2.2
     * @access protected
     *
     * @return array Control fields.
     */
    protected function init_fields()
    {
    }
    /**
     * Prepare fields.
     *
     * Process image size control fields before adding them to `add_control()`.
     *
     * @since 1.2.2
     * @access protected
     *
     * @param array $fields Image size control fields.
     *
     * @return array Processed fields.
     */
    protected function prepare_fields($fields)
    {
    }
    /**
     * Get image sizes.
     *
     * Retrieve available image sizes after filtering `include` and `exclude` arguments.
     *
     * @since 2.0.0
     * @access private
     *
     * @return array Filtered image sizes.
     */
    private function get_image_sizes()
    {
    }
    /**
     * Get default options.
     *
     * Retrieve the default options of the image size control. Used to return the
     * default options while initializing the image size control.
     *
     * @since 1.9.0
     * @access protected
     *
     * @return array Default image size control options.
     */
    protected function get_default_options()
    {
    }
}
/**
 * Elementor text shadow control.
 *
 * A base control for creating text shadow control. Displays input fields to define
 * the text shadow including the horizontal shadow, vertical shadow, shadow blur and
 * shadow color.
 *
 * @since 1.6.0
 */
class Group_Control_Text_Shadow extends \Elementor\Group_Control_Base
{
    /**
     * Fields.
     *
     * Holds all the text shadow control fields.
     *
     * @since 1.6.0
     * @access protected
     * @static
     *
     * @var array Text shadow control fields.
     */
    protected static $fields;
    /**
     * Get text shadow control type.
     *
     * Retrieve the control type, in this case `text-shadow`.
     *
     * @since 1.6.0
     * @access public
     * @static
     *
     * @return string Control type.
     */
    public static function get_type()
    {
    }
    /**
     * Init fields.
     *
     * Initialize text shadow control fields.
     *
     * @since 1.6.0
     * @access protected
     *
     * @return array Control fields.
     */
    protected function init_fields()
    {
    }
    /**
     * Get default options.
     *
     * Retrieve the default options of the text shadow control. Used to return the
     * default options while initializing the text shadow control.
     *
     * @since 1.9.0
     * @access protected
     *
     * @return array Default text shadow control options.
     */
    protected function get_default_options()
    {
    }
}
/**
 * Elementor text stroke control.
 *
 * A group control for creating a stroke effect on text. Displays input fields to define
 * the text stroke and color stroke.
 *
 * @since 3.5.0
 */
class Group_Control_Text_Stroke extends \Elementor\Group_Control_Base
{
    /**
     * Fields.
     *
     * Holds all the text stroke control fields.
     *
     * @since 3.5.0
     * @access protected
     * @static
     *
     * @var array Text Stroke control fields.
     */
    protected static $fields;
    /**
     * Get text stroke control type.
     *
     * Retrieve the control type, in this case `text-stroke`.
     *
     * @since 3.5.0
     * @access public
     * @static
     *
     * @return string Control type.
     */
    public static function get_type()
    {
    }
    /**
     * Init fields.
     *
     * Initialize text stroke control fields.
     *
     * @since 3.5.0
     * @access protected
     *
     * @return array Control fields.
     */
    protected function init_fields()
    {
    }
    /**
     * Get default options.
     *
     * Retrieve the default options of the text stroke control. Used to return the
     * default options while initializing the text stroke control.
     *
     * @since 3.5.0
     * @access protected
     *
     * @return array Default text stroke control options.
     */
    protected function get_default_options()
    {
    }
}
/**
 * Elementor heading control.
 *
 * A base control for creating heading control. Displays a text heading between
 * controls in the panel.
 *
 * @since 1.0.0
 */
class Control_Heading extends \Elementor\Base_UI_Control
{
    /**
     * Get heading control type.
     *
     * Retrieve the control type, in this case `heading`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get heading control default settings.
     *
     * Retrieve the default settings of the heading control. Used to return the
     * default settings while initializing the heading control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render heading control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor hidden control.
 *
 * A base control for creating hidden control. Used to save additional data in
 * the database without a visual presentation in the panel.
 *
 * @since 1.0.0
 */
class Control_Hidden extends \Elementor\Base_Data_Control
{
    /**
     * Get hidden control type.
     *
     * Retrieve the control type, in this case `hidden`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render hidden control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor hover animation control.
 *
 * A base control for creating hover animation control. Displays a select box
 * with the available hover animation effects @see Control_Hover_Animation::get_animations()
 *
 * @since 1.0.0
 */
class Control_Hover_Animation extends \Elementor\Base_Data_Control
{
    /**
     * Animations.
     *
     * Holds all the available hover animation effects of the control.
     *
     * @access private
     * @static
     *
     * @var array
     */
    protected static $_animations;
    /**
     * Get hover animation control type.
     *
     * Retrieve the control type, in this case `hover_animation`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get animations.
     *
     * Retrieve the available hover animation effects.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return array Available hover animation.
     */
    public static function get_animations()
    {
    }
    public static function get_default_animations() : array
    {
    }
    /**
     * Render hover animation control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get hover animation control default settings.
     *
     * Retrieve the default settings of the hover animation control. Used to return
     * the default settings while initializing the hover animation control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    public static function get_assets($setting)
    {
    }
}
/**
 * Elementor icon control.
 *
 * A base control for creating an icon control. Displays a font icon select box
 * field. The control accepts `include` or `exclude` arguments to set a partial
 * list of icons.
 *
 * @since 1.0.0
 * @deprecated 2.6.0 Use `Control_Icons` class instead.
 */
class Control_Icon extends \Elementor\Base_Data_Control
{
    /**
     * Get icon control type.
     *
     * Retrieve the control type, in this case `icon`.
     *
     * @since 1.0.0
     * @deprecated 2.6.0 Use `Control_Icons` class instead.
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get icons.
     *
     * Retrieve all the available icons.
     *
     * @since 1.0.0
     * @deprecated 2.6.0 Use `Control_Icons` class instead.
     * @access public
     * @static
     *
     * @return array Available icons.
     */
    public static function get_icons()
    {
    }
    /**
     * Get icons control default settings.
     *
     * Retrieve the default settings of the icons control. Used to return the default
     * settings while initializing the icons control.
     *
     * @since 1.0.0
     * @deprecated 2.6.0 Use `Control_Icons` class instead.
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render icons control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @deprecated 2.6.0 Use `Control_Icons` class instead.
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor image dimensions control.
 *
 * A base control for creating image dimension control. Displays image width
 * input, image height input and an apply button.
 *
 * @since 1.0.0
 */
class Control_Image_Dimensions extends \Elementor\Control_Base_Multiple
{
    /**
     * Get image dimensions control type.
     *
     * Retrieve the control type, in this case `image_dimensions`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get image dimensions control default values.
     *
     * Retrieve the default value of the image dimensions control. Used to return the
     * default values while initializing the image dimensions control.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Get image dimensions control default settings.
     *
     * Retrieve the default settings of the image dimensions control. Used to return
     * the default settings while initializing the image dimensions control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render image dimensions control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Image editor support.
     *
     * Used to determine whether the editor supports a given image mime-type.
     *
     * @since 2.0.0
     * @access private
     *
     * @return bool Whether the editor supports the given mime-type.
     */
    private function is_image_editor_supports()
    {
    }
}
/**
 * Elementor Notice control.
 *
 * A base control specific for creating Notices in the Editor panels.
 *
 * @since 3.19.0
 */
class Control_Notice extends \Elementor\Base_UI_Control
{
    /**
     * Get notice control type.
     *
     * Retrieve the control type, in this case `notice`.
     *
     * @since 3.19.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render notice control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 3.19.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get notice control default settings.
     *
     * Retrieve the default settings of the notice control. Used to return the
     * default settings while initializing the notice control.
     *
     * @since 3.19.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor popover toggle control.
 *
 * A base control for creating a popover toggle control. By default displays a toggle
 * button to open and close a popover.
 *
 * @since 1.9.0
 */
class Control_Popover_Toggle extends \Elementor\Base_Data_Control
{
    /**
     * Get popover toggle control type.
     *
     * Retrieve the control type, in this case `popover_toggle`.
     *
     * @since 1.9.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get popover toggle control default settings.
     *
     * Retrieve the default settings of the popover toggle control. Used to
     * return the default settings while initializing the popover toggle
     * control.
     *
     * @since 1.9.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render popover toggle control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.9.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor raw HTML control.
 *
 * A base control for creating raw HTML control. Displays HTML markup between
 * controls in the panel.
 *
 * @since 1.0.0
 */
class Control_Raw_Html extends \Elementor\Base_UI_Control
{
    /**
     * Get raw html control type.
     *
     * Retrieve the control type, in this case `raw_html`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render raw html control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get raw html control default settings.
     *
     * Retrieve the default settings of the raw html control. Used to return the
     * default settings while initializing the raw html control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor section control.
 *
 * A base control for creating section control. Displays a header that
 * functions as a toggle to show or hide a set of controls.
 *
 * Note: Do not use it directly, instead use `$widget->start_controls_section()`
 * and `$widget->end_controls_section()` to wrap a set of controls.
 *
 * @since 1.0.0
 */
class Control_Section extends \Elementor\Base_UI_Control
{
    /**
     * Get section control type.
     *
     * Retrieve the control type, in this case `section`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render section control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor select control.
 *
 * A base control for creating select control. Displays a simple select box.
 * It accepts an array in which the `key` is the option value and the `value` is
 * the option name.
 *
 * @since 1.0.0
 */
class Control_Select extends \Elementor\Base_Data_Control
{
    /**
     * Get select control type.
     *
     * Retrieve the control type, in this case `select`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get select control default settings.
     *
     * Retrieve the default settings of the select control. Used to return the
     * default settings while initializing the select control.
     *
     * @since 2.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render select control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor select2 control.
 *
 * A base control for creating select2 control. Displays a select box control
 * based on select2 jQuery plugin @see https://select2.github.io/ .
 * It accepts an array in which the `key` is the value and the `value` is the
 * option name. Set `multiple` to `true` to allow multiple value selection.
 *
 * @since 1.0.0
 */
class Control_Select2 extends \Elementor\Base_Data_Control
{
    /**
     * Get select2 control type.
     *
     * Retrieve the control type, in this case `select2`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get select2 control default settings.
     *
     * Retrieve the default settings of the select2 control. Used to return the
     * default settings while initializing the select2 control.
     *
     * @since 1.8.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
    /**
     * Render select2 control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor structure control.
 *
 * A base control for creating structure control. A private control for section
 * columns structure.
 *
 * @since 1.0.0
 */
class Control_Structure extends \Elementor\Base_Data_Control
{
    /**
     * Get structure control type.
     *
     * Retrieve the control type, in this case `structure`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render structure control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get structure control default settings.
     *
     * Retrieve the default settings of the structure control. Used to return the
     * default settings while initializing the structure control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor switcher control.
 *
 * A base control for creating switcher control. Displays an on/off switcher,
 * basically a fancy UI representation of a checkbox.
 *
 * @since 1.0.0
 */
class Control_Switcher extends \Elementor\Base_Data_Control
{
    /**
     * Get switcher control type.
     *
     * Retrieve the control type, in this case `switcher`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render switcher control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
    /**
     * Get switcher control default settings.
     *
     * Retrieve the default settings of the switcher control. Used to return the
     * default settings while initializing the switcher control.
     *
     * @since 1.0.0
     * @access protected
     *
     * @return array Control default settings.
     */
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor tab control.
 *
 * A base control for creating tab control. Displays a tab header for a set of
 * controls.
 *
 * Note: Do not use it directly, instead use: `$widget->start_controls_tab()`
 * and in the end `$widget->end_controls_tab()`.
 *
 * @since 1.0.0
 */
class Control_Tab extends \Elementor\Base_UI_Control
{
    /**
     * Get tab control type.
     *
     * Retrieve the control type, in this case `tab`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render tab control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor tabs control.
 *
 * A base control for creating tabs control. Displays a tabs header for `tab`
 * controls.
 *
 * Note: Do not use it directly, instead use: `$widget->start_controls_tabs()`
 * and in the end `$widget->end_controls_tabs()`.
 *
 * @since 1.0.0
 */
class Control_Tabs extends \Elementor\Base_UI_Control
{
    /**
     * Get tabs control type.
     *
     * Retrieve the control type, in this case `tabs`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Render tabs control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor text shadow control.
 *
 * A base control for creating text shadows control. Displays input fields for
 * horizontal shadow, vertical shadow, shadow blur and shadow color.
 *
 * @since 1.6.0
 */
class Control_Text_Shadow extends \Elementor\Control_Base_Multiple
{
    /**
     * Get text shadow control type.
     *
     * Retrieve the control type, in this case `text_shadow`.
     *
     * @since 1.6.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get text shadow control default values.
     *
     * Retrieve the default value of the text shadow control. Used to return the
     * default values while initializing the text shadow control.
     *
     * @since 1.6.0
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Get text shadow control sliders.
     *
     * Retrieve the sliders of the text shadow control. Sliders are used while
     * rendering the control output in the editor.
     *
     * @since 1.6.0
     * @access public
     *
     * @return array Control sliders.
     */
    public function get_sliders()
    {
    }
    /**
     * Render text shadow control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.6.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor Visual Choice control.
 *
 * This control extends the base Choose control allowing the user to choose between options represented by SVG or Image.
 *
 * @since 3.28.0
 */
class Control_Visual_Choice extends \Elementor\Base_Data_Control
{
    public function get_type()
    {
    }
    public function content_template()
    {
    }
    protected function get_default_settings()
    {
    }
}
/**
 * Elementor WordPress widget control.
 *
 * A base control for creating WordPress widget control. Displays native
 * WordPress widgets. This a private control for internal use.
 *
 * @since 1.0.0
 */
class Control_WP_Widget extends \Elementor\Base_Data_Control
{
    /**
     * Get WordPress widget control type.
     *
     * Retrieve the control type, in this case `wp_widget`.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Control type.
     */
    public function get_type()
    {
    }
    /**
     * Get WordPress widget control default values.
     *
     * Retrieve the default value of the WordPress widget control. Used to return the
     * default values while initializing the WordPress widget control.
     *
     * @since 1.4.3
     * @access public
     *
     * @return array Control default value.
     */
    public function get_default_value()
    {
    }
    /**
     * Render WordPress widget control output in the editor.
     *
     * Used to generate the control HTML in the editor using Underscore JS
     * template. The variables for the class are available using `data` JS
     * object.
     *
     * @since 1.0.0
     * @access public
     */
    public function content_template()
    {
    }
}
/**
 * Elementor repeater element.
 *
 * Elementor repeater handler class is responsible for initializing the repeater.
 *
 * @since 1.0.0
 */
class Repeater extends \Elementor\Element_Base
{
    /**
     * Repeater counter.
     *
     * Holds the Repeater counter data. Default is `0`.
     *
     * @since 1.0.0
     * @access private
     * @static
     *
     * @var int Repeater counter.
     */
    private static $counter = 0;
    /**
     * Holds the count of the CURRENT instance
     *
     * @var int
     */
    private $id;
    /**
     * Repeater constructor.
     *
     * Initializing Elementor repeater element.
     *
     * @since 1.0.7
     * @access public
     *
     * @param array      $data Optional. Element data. Default is an empty array.
     * @param array|null $args Optional. Element default arguments. Default is null.
     */
    public function __construct(array $data = [], array $args = null)
    {
    }
    /**
     * Get repeater name.
     *
     * Retrieve the repeater name.
     *
     * @since 1.0.7
     * @access public
     *
     * @return string Repeater name.
     */
    public function get_name()
    {
    }
    /**
     * Get repeater type.
     *
     * Retrieve the repeater type.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @return string Repeater type.
     */
    public static function get_type()
    {
    }
    /**
     * Add new repeater control to stack.
     *
     * Register a repeater control to allow the user to set/update data.
     *
     * This method should be used inside `register_controls()`.
     *
     * @since 1.0.0
     * @access public
     *
     * @param string $id      Repeater control ID.
     * @param array  $args    Repeater control arguments.
     * @param array  $options Optional. Repeater control options. Default is an
     *                        empty array.
     *
     * @return bool True if repeater control added, False otherwise.
     */
    public function add_control($id, array $args, $options = [])
    {
    }
    /**
     * Get repeater fields.
     *
     * Retrieve the fields from the current repeater control.
     *
     * @since 1.5.0
     * @deprecated 2.1.0 Use `get_controls()` method instead.
     * @access public
     *
     * @return array Repeater fields.
     */
    public function get_fields()
    {
    }
    /**
     * Get default child type.
     *
     * Retrieve the repeater child type based on element data.
     *
     * Note that repeater does not support children, therefore it returns false.
     *
     * @since 1.0.0
     * @access protected
     *
     * @param array $element_data Element ID.
     *
     * @return false Repeater default child type or False if type not found.
     */
    protected function _get_default_child_type(array $element_data)
    {
    }
    protected function handle_control_position(array $args, $control_id, $overwrite)
    {
    }
}
/**
 * Elementor embed.
 *
 * Elementor embed handler class is responsible for Elementor embed functionality.
 * The class holds the supported providers with their embed patters, and handles
 * their custom properties to create custom HTML with the embedded content.
 *
 * @since 1.5.0
 */
class Embed
{
    /**
     * Provider match masks.
     *
     * Holds a list of supported providers with their URL structure in a regex format.
     *
     * @since 1.5.0
     * @access private
     * @static
     *
     * @var array Provider URL structure regex.
     */
    private static $provider_match_masks = ['youtube' => '/^.*(?:youtu\\.be\\/|youtube(?:-nocookie)?\\.com\\/(?:(?:watch)?\\?(?:.*&)?vi?=|(?:embed|v|vi|user|shorts)\\/))([^\\?&\\"\'>]+)/', 'vimeo' => '/^.*vimeo\\.com\\/(?:[a-z]*\\/)*([‌​0-9]{6,11})[?]?.*/', 'dailymotion' => '/^.*dailymotion.com\\/(?:video|hub)\\/([^_]+)[^#]*(#video=([^_&]+))?/', 'videopress' => ['/^(?:http(?:s)?:\\/\\/)?videos\\.files\\.wordpress\\.com\\/([a-zA-Z\\d]{8,})\\//i', '/^(?:http(?:s)?:\\/\\/)?(?:www\\.)?video(?:\\.word)?press\\.com\\/(?:v|embed)\\/([a-zA-Z\\d]{8,})(.+)?/i']];
    /**
     * Embed patterns.
     *
     * Holds a list of supported providers with their embed patters.
     *
     * @since 1.5.0
     * @access private
     * @static
     *
     * @var array Embed patters.
     */
    private static $embed_patterns = ['youtube' => 'https://www.youtube{NO_COOKIE}.com/embed/{VIDEO_ID}?feature=oembed', 'vimeo' => 'https://player.vimeo.com/video/{VIDEO_ID}#t={TIME}', 'dailymotion' => 'https://dailymotion.com/embed/video/{VIDEO_ID}', 'videopress' => 'https://videopress.com/embed/{VIDEO_ID}'];
    /**
     * Get video properties.
     *
     * Retrieve the video properties for a given video URL.
     *
     * @since 1.5.0
     * @access public
     * @static
     *
     * @param string $video_url Video URL.
     *
     * @return null|array The video properties, or null.
     */
    public static function get_video_properties($video_url)
    {
    }
    /**
     * Get embed URL.
     *
     * Retrieve the embed URL for a given video.
     *
     * @since 1.5.0
     * @access public
     * @static
     *
     * @param string $video_url        Video URL.
     * @param array  $embed_url_params Optional. Embed parameters. Default is an
     *                                 empty array.
     * @param array  $options          Optional. Embed options. Default is an
     *                                 empty array.
     *
     * @return null|array The video properties, or null.
     */
    public static function get_embed_url($video_url, array $embed_url_params = [], array $options = [])
    {
    }
    /**
     * Get embed HTML.
     *
     * Retrieve the final HTML of the embedded URL.
     *
     * @since 1.5.0
     * @access public
     * @static
     *
     * @param string $video_url        Video URL.
     * @param array  $embed_url_params Optional. Embed parameters. Default is an
     *                                 empty array.
     * @param array  $options          Optional. Embed options. Default is an
     *                                 empty array.
     * @param array  $frame_attributes Optional. IFrame attributes. Default is an
     *                                 empty array.
     *
     * @return string The embed HTML.
     */
    public static function get_embed_html($video_url, array $embed_url_params = [], array $options = [], array $frame_attributes = [])
    {
    }
    /**
     * Get oembed data from the cache.
     * if not exists in the cache it will fetch from provider and then save to the cache.
     *
     * @param string $oembed_url
     * @param string $cached_post_id
     *
     * @return array|null
     */
    public static function get_oembed_data($oembed_url, $cached_post_id)
    {
    }
    /**
     * Fetch oembed data from oembed provider.
     *
     * @param string $oembed_url
     * @return array|null
     */
    public static function fetch_oembed_data($oembed_url)
    {
    }
    /**
     * @param string          $oembed_url
     * @param null|string|int $cached_post_id
     *
     * @return string|null
     */
    public static function get_embed_thumbnail_html($oembed_url, $cached_post_id = null)
    {
    }
}
/**
 * Elementor heartbeat.
 *
 * Elementor heartbeat handler class is responsible for initializing Elementor
 * heartbeat. The class communicates with WordPress Heartbeat API while working
 * with Elementor.
 *
 * @since 1.0.0
 */
class Heartbeat
{
    /**
     * Heartbeat received.
     *
     * Locks the Heartbeat response received when editing with Elementor.
     *
     * Fired by `heartbeat_received` filter.
     *
     * @since 1.0.0
     * @access public
     *
     * @param array $response The Heartbeat response.
     * @param array $data     The `$_POST` data sent.
     *
     * @return array Heartbeat response received.
     */
    public function heartbeat_received($response, $data)
    {
    }
    /**
     * Refresh nonces.
     *
     * Filter the nonces to send to the editor when editing with Elementor. Used
     * to refresh the nonce when the nonce expires while editing. This way the
     * user doesn't need to log-in again as Elementor fetches the new nonce from
     * the server using ajax.
     *
     * Fired by `wp_refresh_nonces` filter.
     *
     * @since 1.8.0
     * @access public
     *
     * @param array $response The no-priv Heartbeat response object or array.
     * @param array $data     The `$_POST` data sent.
     *
     * @return array Refreshed nonces.
     */
    public function refresh_nonces($response, $data)
    {
    }
    /**
     * Heartbeat constructor.
     *
     * Initializing Elementor heartbeat.
     *
     * @since 1.0.0
     * @access public
     */
    public function __construct()
    {
    }
}
/**
 * Group control interface.
 *
 * An interface for Elementor group control.
 *
 * @since 1.0.0
 */
interface Group_Control_Interface
{
    /**
     * Get group control type.
     *
     * Retrieve the group control type.
     *
     * @since 1.0.0
     * @access public
     * @static
     */
    public static function get_type();
}
/**
 * Elementor has validation interface.
 *
 * @param array $control_data The value to validate.
 * @return bool True on valid, throws an exception on error.
 * @throws \Exception If validation fails.
 */
interface Has_Validation
{
    public function validate(array $control_data) : bool;
}
/**
 * Elementor WordPress widgets manager.
 *
 * Elementor WordPress widgets manager handler class is responsible for
 * registering and initializing all the supported controls, both regular
 * controls and the group controls.
 *
 * @since 1.5.0
 */
class WordPress_Widgets_Manager
{
    /**
     * WordPress widgets manager constructor.
     *
     * Initializing the WordPress widgets manager in Elementor editor.
     *
     * @since 1.5.0
     * @access public
     */
    public function __construct()
    {
    }
    /**
     * Before enqueue scripts.
     *
     * Prints custom scripts required to run WordPress widgets in Elementor
     * editor.
     *
     * Fired by `elementor/editor/before_enqueue_scripts` action.
     *
     * @since 1.5.0
     * @access public
     */
    public function before_enqueue_scripts()
    {
    }
    /**
     * WordPress widgets footer.
     *
     * Prints WordPress widgets scripts in Elementor editor footer.
     *
     * Fired by `elementor/editor/footer` action.
     *
     * @since 1.5.0
     * @access public
     */
    public function footer()
    {
    }
}
/**
 * Elementor settings controls.
 *
 * Elementor settings controls handler class responsible for creating the final
 * HTML for various input field types used in Elementor settings pages.
 *
 * @since 1.0.0
 */
class Settings_Controls
{
    /**
     * Render settings control.
     *
     * Generates the final HTML on the frontend for any given field based on
     * the field type (text, select, checkbox, raw HTML, etc.).
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param array $field Optional. Field data. Default is an empty array.
     */
    public static function render($field = [])
    {
    }
    /**
     * Render text control.
     *
     * Generates the final HTML for text controls.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function text(array $field)
    {
    }
    /**
     * Render checkbox control.
     *
     * Generates the final HTML for checkbox controls.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function checkbox(array $field)
    {
    }
    /**
     * Render checkbox list control.
     *
     * Generates the final HTML for checkbox list controls.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function checkbox_list(array $field)
    {
    }
    /**
     * Render select control.
     *
     * Generates the final HTML for select controls.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function select(array $field)
    {
    }
    /**
     * Render checkbox list control for CPT.
     *
     * Generates the final HTML for checkbox list controls populated with Custom Post Types.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function checkbox_list_cpt(array $field)
    {
    }
    /**
     * Render checkbox list control for user roles.
     *
     * Generates the final HTML for checkbox list controls populated with user roles.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function checkbox_list_roles(array $field)
    {
    }
    /**
     * Render raw HTML control.
     *
     * Generates the final HTML for raw HTML controls.
     *
     * @since 2.0.0
     * @access private
     * @static
     *
     * @param array $field Field data.
     */
    private static function raw_html(array $field)
    {
    }
}
/**
 * Elementor settings validations.
 *
 * Elementor settings validations handler class is responsible for validating settings
 * fields.
 *
 * @since 1.0.0
 */
class Settings_Validations
{
    /**
     * Validate HTML field.
     *
     * Sanitize content for allowed HTML tags and remove backslashes before quotes.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param string $input Input field.
     *
     * @return string Input field.
     */
    public static function html($input)
    {
    }
    /**
     * Validate checkbox list.
     *
     * Make sure that an empty checkbox list field will return an array.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param mixed $input Input field.
     *
     * @return mixed Input field.
     */
    public static function checkbox_list($input)
    {
    }
    /**
     * Current Time
     *
     * Used to return current time
     *
     * @since 2.5.0
     * @access public
     * @static
     *
     * @param mixed $input Input field.
     *
     * @return int
     */
    public static function current_time($input)
    {
    }
    /**
     * Clear cache.
     *
     * Delete post meta containing the post CSS file data. And delete the actual
     * CSS files from the upload directory.
     *
     * @since 1.4.8
     * @access public
     * @static
     *
     * @param mixed $input Input field.
     *
     * @return mixed Input field.
     */
    public static function clear_cache($input)
    {
    }
}
/**
 * Elementor shapes.
 *
 * Elementor shapes handler class is responsible for setting up the supported
 * shape dividers.
 *
 * @since 1.3.0
 */
class Shapes
{
    /**
     * The exclude filter.
     */
    const FILTER_EXCLUDE = 'exclude';
    /**
     * The include filter.
     */
    const FILTER_INCLUDE = 'include';
    /**
     * Shapes.
     *
     * Holds the list of supported shapes.
     *
     * @since 1.3.0
     * @access private
     * @static
     *
     * @var array A list of supported shapes.
     */
    private static $shapes;
    /**
     * Get shapes.
     *
     * Retrieve a shape from the lists of supported shapes. If no shape specified
     * it will return all the supported shapes.
     *
     * @since 1.3.0
     * @access public
     * @static
     *
     * @param array $shape Optional. Specific shape. Default is `null`.
     *
     * @return array The specified shape or a list of all the supported shapes.
     */
    public static function get_shapes($shape = null)
    {
    }
    /**
     * Filter shapes.
     *
     * Retrieve shapes filtered by a specific condition, from the list of
     * supported shapes.
     *
     * @since 1.3.0
     * @access public
     * @static
     *
     * @param string $by     Specific condition to filter by.
     * @param string $filter Optional. Comparison condition to filter by.
     *                       Default is `include`.
     *
     * @return array A list of filtered shapes.
     */
    public static function filter_shapes($by, $filter = self::FILTER_INCLUDE)
    {
    }
    /**
     * Get shape path.
     *
     * For a given shape, retrieve the file path.
     *
     * @since 1.3.0
     * @access public
     * @static
     *
     * @param string $shape       The shape.
     * @param bool   $is_negative Optional. Whether the file name is negative or
     *                            not. Default is `false`.
     *
     * @return string Shape file path.
     */
    public static function get_shape_path($shape, $is_negative = false)
    {
    }
    /**
     * Init shapes.
     *
     * Set the supported shapes.
     *
     * @since 1.3.0
     * @access private
     * @static
     */
    private static function init_shapes()
    {
    }
    /**
     * Get Additional Shapes
     *
     * Used to add custom shapes to elementor.
     *
     * @since 2.5.0
     *
     * @return array
     */
    private static function get_additional_shapes()
    {
    }
    /**
     * Get Additional Shapes For Config
     *
     * Used to set additional shape paths for editor
     *
     * @since 2.5.0
     *
     * @return array|bool
     */
    public static function get_additional_shapes_for_config()
    {
    }
}
/**
 * Elementor stylesheet.
 *
 * Elementor stylesheet handler class responsible for setting up CSS rules and
 * properties, and all the CSS `@media` rule with supported viewport width.
 *
 * @since 1.0.0
 */
class Stylesheet
{
    /**
     * CSS Rules.
     *
     * Holds the list of CSS rules.
     *
     * @since 1.0.0
     * @access private
     *
     * @var array A list of CSS rules.
     */
    private $rules = [];
    /**
     * Devices.
     *
     * Holds the list of devices.
     *
     * @since 1.0.0
     * @access private
     *
     * @var array A list of devices.
     */
    private $devices = [];
    /**
     * Raw CSS.
     *
     * Holds the raw CSS.
     *
     * @since 1.0.0
     * @access private
     *
     * @var array The raw CSS.
     */
    private $raw = [];
    /**
     * Parse CSS rules.
     *
     * Goes over the list of CSS rules and generates the final CSS.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param array $rules CSS rules.
     *
     * @return string Parsed rules.
     */
    public static function parse_rules(array $rules)
    {
    }
    /**
     * Parse CSS properties.
     *
     * Goes over the selector properties and generates the CSS of the selector.
     *
     * @since 1.0.0
     * @access public
     * @static
     *
     * @param array $properties CSS properties.
     *
     * @return string Parsed properties.
     */
    public static function parse_properties(array $properties)
    {
    }
    /**
     * Add device.
     *
     * Add a new device to the devices list.
     *
     * @since 1.0.0
     * @access public
     *
     * @param string $device_name      Device name.
     * @param string $device_max_point Device maximum point.
     *
     * @return Stylesheet The current stylesheet class instance.
     */
    public function add_device($device_name, $device_max_point)
    {
    }
    /**
     * Add rules.
     *
     * Add a new CSS rule to the rules list.
     *
     * @since 1.0.0
     * @access public
     *
     * @param string       $selector    CSS selector.
     * @param array|string $style_rules Optional. Style rules. Default is `null`.
     * @param array        $query       Optional. Media query. Default is `null`.
     *
     * @return Stylesheet The current stylesheet class instance.
     */
    public function add_rules($selector, $style_rules = null, array $query = null)
    {
    }
    /**
     * Add raw CSS.
     *
     * Add a raw CSS rule.
     *
     * @since 1.0.8
     * @access public
     *
     * @param string $css    The raw CSS.
     * @param string $device Optional. The device. Default is empty.
     *
     * @return Stylesheet The current stylesheet class instance.
     */
    public function add_raw_css($css, $device = '')
    {
    }
    /**
     * Get CSS rules.
     *
     * Retrieve the CSS rules.
     *
     * @since 1.0.5
     * @access public
     *
     * @param string $device   Optional. The device. Default is empty.
     * @param string $selector Optional. CSS selector. Default is empty.
     * @param string $property Optional. CSS property. Default is empty.
     *
     * @return null|array CSS rules, or `null` if not rules found.
     */
    public function get_rules($device = null, $selector = null, $property = null)
    {
    }
    /**
     * To string.
     *
     * This magic method responsible for parsing the rules into one CSS string.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string CSS style.
     */
    public function __toString()
    {
    }
    /**
     * Query to hash.
     *
     * Turns the media query into a hashed string that represents the query
     * endpoint in the rules list.
     *
     * @since 1.2.0
     * @access private
     *
     * @param array $query CSS media query.
     *
     * @return string Hashed string of the query.
     */
    private function query_to_hash(array $query)
    {
    }
    /**
     * Hash to query.
     *
     * Turns the hashed string to an array that contains the data of the query
     * endpoint.
     *
     * @since 1.2.0
     * @access private
     *
     * @param string $hash Hashed string of the query.
     *
     * @return array Media query data.
     */
    private function hash_to_query($hash)
    {
    }
    /**
     * Add query hash.
     *
     * Register new endpoint query and sort the rules the way they should be
     * displayed in the final stylesheet based on the device and the viewport
     * width.
     *
     * @since 1.2.0
     * @access private
     *
     * @param string $query_hash Hashed string of the query.
     */
    private function add_query_hash($query_hash)
    {
    }
    /**
     * Get query hash style format.
     *
     * Retrieve formatted media query rule with the endpoint width settings.
     *
     * The method returns the CSS `@media` rule and supported viewport width in
     * pixels. It can also handle multiple width endpoints.
     *
     * @since 1.2.0
     * @access private
     *
     * @param string $query_hash The hash of the query.
     *
     * @return string CSS media query.
     */
    private function get_query_hash_style_format($query_hash)
    {
    }
}
class Widget_Common_Optimized extends \Elementor\Widget_Common_Base
{
    const WRAPPER_SELECTOR = '{{WRAPPER}}';
    const WRAPPER_SELECTOR_CHILD = '{{WRAPPER}}';
    const WRAPPER_SELECTOR_HOVER = '{{WRAPPER}}:hover';
    const WRAPPER_SELECTOR_HOVER_CHILD = '{{WRAPPER}}:hover';
    const MASK_SELECTOR_DEFAULT = '{{WRAPPER}}:not( .elementor-widget-image )';
    const MASK_SELECTOR_IMG = '{{WRAPPER}}.elementor-widget-image img';
    const TRANSFORM_SELECTOR_CLASS = '';
    const MARGIN = 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} calc(var(--kit-widget-spacing, 0px) + {{BOTTOM}}{{UNIT}}) {{LEFT}}{{UNIT}};';
    public function get_name()
    {
    }
}
class Widget_Common extends \Elementor\Widget_Common_Base
{
    public function get_name()
    {
    }
}
/**
 * Elementor HTML widget.
 *
 * Elementor widget that insert a custom HTML code into the page.
 *
 * @since 1.0.0
 */
class Widget_Html extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve HTML widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve HTML widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve HTML widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    protected function is_dynamic_content() : bool
    {
    }
    public function show_in_panel()
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register HTML widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render HTML widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render HTML widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
}
/**
 * Elementor Inner Section widget.
 *
 * Elementor widget that creates nested columns within a section.
 *
 * @since 3.5.0
 */
class Widget_Inner_Section extends \Elementor\Widget_Base
{
    /**
     * @inheritDoc
     */
    public static function get_type()
    {
    }
    /**
     * @inheritDoc
     */
    public function get_name()
    {
    }
    /**
     * @inheritDoc
     */
    public function get_title()
    {
    }
    /**
     * @inheritDoc
     */
    public function get_icon()
    {
    }
    /**
     * @inheritDoc
     */
    public function get_categories()
    {
    }
    /**
     * @inheritDoc
     */
    public function get_keywords()
    {
    }
    protected function is_dynamic_content() : bool
    {
    }
}
/**
 * Elementor menu anchor widget.
 *
 * Elementor widget that allows to link and menu to a specific position on the
 * page.
 *
 * @since 1.0.0
 */
class Widget_Menu_Anchor extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve menu anchor widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve menu anchor widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve menu anchor widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    protected function is_dynamic_content() : bool
    {
    }
    /**
     * Get style dependencies.
     *
     * Retrieve the list of style dependencies the widget requires.
     *
     * @since 3.24.0
     * @access public
     *
     * @return array Widget style dependencies.
     */
    public function get_style_depends() : array
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register menu anchor widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render menu anchor widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render menu anchor widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
    protected function on_save(array $settings)
    {
    }
}
/**
 * Elementor HTML widget.
 *
 * Elementor widget that insert a custom HTML code into the page.
 */
class Widget_Read_More extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve Read More widget name.
     *
     * @since 2.4.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve Read More widget title.
     *
     * @since 2.4.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve Read More widget icon.
     *
     * @since 2.4.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.4.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    protected function is_dynamic_content() : bool
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register HTML widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render Read More widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render Read More widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
}
/**
 * Elementor shortcode widget.
 *
 * Elementor widget that insert any shortcodes into the page.
 *
 * @since 1.0.0
 */
class Widget_Shortcode extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve shortcode widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve shortcode widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve shortcode widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    /**
     * Whether the reload preview is required or not.
     *
     * Used to determine whether the reload preview is required.
     *
     * @since 1.0.0
     * @access public
     *
     * @return bool Whether the reload preview is required.
     */
    public function is_reload_preview_required()
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register shortcode widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render shortcode widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render shortcode widget as plain content.
     *
     * Override the default behavior by printing the shortcode instead of rendering it.
     *
     * @since 1.0.0
     * @access public
     */
    public function render_plain_content()
    {
    }
    /**
     * Render shortcode widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
}
/**
 * Elementor sidebar widget.
 *
 * Elementor widget that insert any sidebar into the page.
 *
 * @since 1.0.0
 */
class Widget_Sidebar extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve sidebar widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve sidebar widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve sidebar widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register sidebar widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render sidebar widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render sidebar widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
    /**
     * Render sidebar widget as plain content.
     *
     * Override the default render behavior, don't render sidebar content.
     *
     * @since 1.0.0
     * @access public
     */
    public function render_plain_content()
    {
    }
}
/**
 * Elementor social icons widget.
 *
 * Elementor widget that displays icons to social pages like Facebook and Twitter.
 *
 * @since 1.0.0
 */
class Widget_Social_Icons extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve social icons widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve social icons widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve social icons widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    protected function is_dynamic_content() : bool
    {
    }
    /**
     * Get style dependencies.
     *
     * Retrieve the list of style dependencies the widget requires.
     *
     * @since 3.24.0
     * @access public
     *
     * @return array Widget style dependencies.
     */
    public function get_style_depends() : array
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register social icons widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render social icons widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render social icons widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
}
/**
 * Elementor spacer widget.
 *
 * Elementor widget that inserts a space that divides various elements.
 *
 * @since 1.0.0
 */
class Widget_Spacer extends \Elementor\Widget_Base
{
    /**
     * Get widget name.
     *
     * Retrieve spacer widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve spacer widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve spacer widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget categories.
     *
     * Retrieve the list of categories the spacer widget belongs to.
     *
     * Used to determine where to display the widget in the editor.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Widget categories.
     */
    public function get_categories()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    protected function is_dynamic_content() : bool
    {
    }
    /**
     * Get style dependencies.
     *
     * Retrieve the list of style dependencies the widget requires.
     *
     * @since 3.24.0
     * @access public
     *
     * @return array Widget style dependencies.
     */
    public function get_style_depends() : array
    {
    }
    public function has_widget_inner_wrapper() : bool
    {
    }
    /**
     * Register spacer widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render spacer widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render spacer widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
}
/**
 * Elementor WordPress widget.
 *
 * Elementor widget that displays all the WordPress widgets.
 *
 * @since 1.0.0
 */
class Widget_WordPress extends \Elementor\Widget_Base
{
    /**
     * WordPress widget name.
     *
     * @access private
     *
     * @var string
     */
    private $_widget_name = null;
    /**
     * WordPress widget instance.
     *
     * @access private
     *
     * @var \WP_Widget
     */
    private $_widget_instance = null;
    public function hide_on_search()
    {
    }
    /**
     * Get widget name.
     *
     * Retrieve WordPress widget name.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget name.
     */
    public function get_name()
    {
    }
    /**
     * Get widget title.
     *
     * Retrieve WordPress widget title.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget title.
     */
    public function get_title()
    {
    }
    /**
     * Get widget categories.
     *
     * Retrieve the list of categories the WordPress widget belongs to.
     *
     * Used to determine where to display the widget in the editor.
     *
     * @since 1.0.0
     * @access public
     *
     * @return array Widget categories. Returns either a WordPress category.
     */
    public function get_categories()
    {
    }
    /**
     * Get widget icon.
     *
     * Retrieve WordPress widget icon.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget icon. Returns either a WordPress icon.
     */
    public function get_icon()
    {
    }
    /**
     * Get widget keywords.
     *
     * Retrieve the list of keywords the widget belongs to.
     *
     * @since 2.1.0
     * @access public
     *
     * @return array Widget keywords.
     */
    public function get_keywords()
    {
    }
    /**
     * Get style dependencies.
     *
     * Retrieve the list of style dependencies the widget requires.
     *
     * @since 3.26.0
     * @access public
     *
     * @return array Widget style dependencies.
     */
    public function get_style_depends() : array
    {
    }
    /**
     * Get script dependencies.
     *
     * Retrieve the list of script dependencies the widget requires.
     *
     * @since 3.27.0
     * @access public
     *
     * @return array Widget script dependencies.
     */
    public function get_script_depends() : array
    {
    }
    public function get_help_url()
    {
    }
    /**
     * Whether the reload preview is required or not.
     *
     * Used to determine whether the reload preview is required.
     *
     * @since 1.0.0
     * @access public
     *
     * @return bool Whether the reload preview is required.
     */
    public function is_reload_preview_required()
    {
    }
    /**
     * Retrieve WordPress widget form.
     *
     * Returns the WordPress widget form, to be used in Elementor.
     *
     * @since 1.0.0
     * @access public
     *
     * @return string Widget form.
     */
    public function get_form()
    {
    }
    /**
     * Retrieve WordPress widget instance.
     *
     * Returns an instance of WordPress widget, to be used in Elementor.
     *
     * @since 1.0.0
     * @access public
     *
     * @return \WP_Widget
     */
    public function get_widget_instance()
    {
    }
    /**
     * Retrieve WordPress widget parsed settings.
     *
     * Returns the WordPress widget settings, to be used in Elementor.
     *
     * @access protected
     * @since 2.3.0
     *
     * @return array Parsed settings.
     */
    protected function get_init_settings()
    {
    }
    /**
     * Register WordPress widget controls.
     *
     * Adds different input fields to allow the user to change and customize the widget settings.
     *
     * @since 3.1.0
     * @access protected
     */
    protected function register_controls()
    {
    }
    /**
     * Render WordPress widget output on the frontend.
     *
     * Written in PHP and used to generate the final HTML.
     *
     * @since 1.0.0
     * @access protected
     */
    protected function render()
    {
    }
    /**
     * Render WordPress widget output in the editor.
     *
     * Written as a Backbone JavaScript template and used to generate the live preview.
     *
     * @since 2.9.0
     * @access protected
     */
    protected function content_template()
    {
    }
    /**
     * WordPress widget constructor.
     *
     * Used to run WordPress widget constructor.
     *
     * @since 1.0.0
     * @access public
     *
     * @param array $data Widget data. Default is an empty array.
     * @param array $args Widget arguments. Default is null.
     */
    public function __construct($data = [], $args = null)
    {
    }
    /**
     * Render WordPress widget as plain content.
     *
     * Override the default render behavior, don't render widget content.
     *
     * @since 1.0.0
     * @access public
     *
     * @param array $instance Widget instance. Default is empty array.
     */
    public function render_plain_content($instance = [])
    {
    }
}
namespace Elementor;

function echo_select_your_structure_title()
{
}
