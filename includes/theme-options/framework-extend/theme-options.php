<?php
/*
 * All Theme Options for Carriar theme.
 * Author & Copyright:wpoceans
 * URL: http://themeforest.net/user/wpoceans
 */

function carriar_settings( $settings ) {

  $settings           = array(
    'menu_title'      => CARRIAR_NAME . esc_html__(' Options', 'carriar'),
    'menu_slug'       => sanitize_title(CARRIAR_NAME) . '_options',
    'menu_type'       => 'theme',
    'menu_icon'       => 'dashicons-awards',
    'menu_position'   => '4',
    'ajax_save'       => false,
    'show_reset_all'  => true,
    'framework_title' => CARRIAR_NAME .' <small>V-'. CARRIAR_VERSION .' by <a href="'. CARRIAR_BRAND_URL .'" target="_blank">'. CARRIAR_BRAND_NAME .'</a></small>',
  );

  return $settings;

}
add_filter( 'cs_framework_settings', 'carriar_settings' );

// Theme Framework Options
function carriar_options( $options ) {

  $header = get_posts( 'post_type="headerbuilder"&numberposts=-1' );
  $headers = array( 'default' => esc_html__( 'Default', 'carriar' ) );
  if ( $header ) {
    foreach ( $header as $head ) {
      $headers[ $head->ID ] = $head->post_title;
    }
  }
  $footer = get_posts( 'post_type="footerbuilder"&numberposts=-1' );
  $footers = array( 'default' => esc_html__( 'Default', 'carriar' ));
  if ( $footer ) {
    foreach ( $footer as $foot ) {
      $footers[ $foot->ID ] = $foot->post_title;
    }
  }

  $options      = array(); // remove old options

  // ------------------------------
  // Branding
  // ------------------------------
  $options[]   = array(
    'name'     => 'carriar_theme_branding',
    'title'    => esc_html__('Site Brand', 'carriar'),
    'icon'     => 'fa fa-address-book-o',
    'sections' => array(

      // brand logo tab
      array(
        'name'     => 'brand_logo',
        'title'    => esc_html__('Logo', 'carriar'),
        'icon'     => 'fa fa-picture-o',
        'fields'   => array(

          // Site Logo
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Site Logo', 'carriar')
          ),
          array(
            'id'    => 'carriar_logo',
            'type'  => 'image',
            'title' => esc_html__('Default Logo', 'carriar'),
            'info'  => esc_html__('Upload your default logo here. If you not upload, then site title will load in this logo location.', 'carriar'),
            'add_title' => esc_html__('Add Logo', 'carriar'),
          ),
          array(
            'id'          => 'carriar_logo_top',
            'type'        => 'number',
            'title'       => esc_html__('Logo Top Space', 'carriar'),
            'attributes'  => array( 'placeholder' => 5 ),
            'unit'        => 'px',
          ),
          array(
            'id'          => 'carriar_logo_bottom',
            'type'        => 'number',
            'title'       => esc_html__('Logo Bottom Space', 'carriar'),
            'attributes'  => array( 'placeholder' => 5 ),
            'unit'        => 'px',
          ),
          // WordPress Admin Logo
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('WordPress Admin Logo', 'carriar')
          ),
          array(
            'id'    => 'brand_logo_wp',
            'type'  => 'image',
            'title' => esc_html__('Login logo', 'carriar'),
            'info'  => esc_html__('Upload your WordPress login page logo here.', 'carriar'),
            'add_title' => esc_html__('Add Login Logo', 'carriar'),
          ),
        ) // end: fields
      ), // end: section
    ),
  );

  // ------------------------------
  // Layout
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_layout',
    'title'  => esc_html__('Theme Layout', 'carriar'),
    'icon'   => 'fa fa-th-large'
  );

  $options[]      = array(
    'name'        => 'theme_general',
    'title'       => esc_html__('General Settings', 'carriar'),
    'icon'        => 'fa fa-cog',

    // begin: fields
    'fields'      => array(

      // -----------------------------
      // Begin: Responsive
      // -----------------------------
       array(
        'id'    => 'theme_responsive',
        'off_text'  => 'No',
        'on_text'  => 'Yes',
        'type'  => 'switcher',
        'title' => esc_html__('Responsive', 'carriar'),
        'info' => esc_html__('Turn on if you don\'t want your site to be responsive.', 'carriar'),
        'default' => false,
      ),
      array(
        'id'    => 'theme_preloder',
        'off_text'  => 'No',
        'on_text'  => 'Yes',
        'type'  => 'switcher',
        'title' => esc_html__('Preloder', 'carriar'),
        'info' => esc_html__('Turn off if you don\'t want your site to be Preloder.', 'carriar'),
        'default' => true,
      ),
       array(
        'id'    => 'preloader_image',
        'type'  => 'image',
        'title' => esc_html__('Preloader Logo', 'carriar'),
        'info'  => esc_html__('Upload your preoader logo here. If you not upload, then site preoader will load in this preloader location.', 'carriar'),
        'add_title' => esc_html__('Add Logo', 'carriar'),
        'dependency' => array( 'theme_preloder', '==', 'true' ),
      ),
      array(
        'id'    => 'theme_layout_width',
        'type'  => 'image_select',
        'title' => esc_html__('Full Width & Extra Width', 'carriar'),
        'info' => esc_html__('Boxed or Fullwidth? Choose your site layout width. Default : Full Width', 'carriar'),
        'options'      => array(
          'container'    => CARRIAR_CS_IMAGES .'/boxed-width.jpg',
          'container-fluid'    => CARRIAR_CS_IMAGES .'/full-width.jpg',
        ),
        'default'      => 'container-fluid',
        'radio'      => true,
      ),
       array(
        'id'    => 'theme_page_comments',
        'type'  => 'switcher',
        'title' => esc_html__('Hide Page Comments?', 'carriar'),
        'label' => esc_html__('Yes! Hide Page Comments.', 'carriar'),
        'on_text' => esc_html__('Yes', 'carriar'),
        'off_text' => esc_html__('No', 'carriar'),
        'default' => false,
      ),
      array(
        'type'    => 'notice',
        'class'   => 'info cs-carriar-heading',
        'content' => esc_html__('Background Options', 'carriar'),
        'dependency' => array( 'theme_layout_width_container', '==', 'true' ),
      ),
      array(
        'id'             => 'theme_layout_bg_type',
        'type'           => 'select',
        'title'          => esc_html__('Background Type', 'carriar'),
        'options'        => array(
          'bg-image' => esc_html__('Image', 'carriar'),
          'bg-pattern' => esc_html__('Pattern', 'carriar'),
        ),
        'dependency' => array( 'theme_layout_width_container', '==', 'true' ),
      ),
      array(
        'id'    => 'theme_layout_bg_pattern',
        'type'  => 'image_select',
        'title' => esc_html__('Background Pattern', 'carriar'),
        'info' => esc_html__('Select background pattern', 'carriar'),
        'options'      => array(
          'pattern-1'    => CARRIAR_CS_IMAGES . '/pattern-1.png',
          'pattern-2'    => CARRIAR_CS_IMAGES . '/pattern-2.png',
          'pattern-3'    => CARRIAR_CS_IMAGES . '/pattern-3.png',
          'pattern-4'    => CARRIAR_CS_IMAGES . '/pattern-4.png',
          'custom-pattern'  => CARRIAR_CS_IMAGES . '/pattern-5.png',
        ),
        'default'      => 'pattern-1',
        'radio'      => true,
        'dependency' => array( 'theme_layout_width_container|theme_layout_bg_type', '==|==', 'true|bg-pattern' ),
      ),
      array(
        'id'      => 'custom_bg_pattern',
        'type'    => 'upload',
        'title'   => esc_html__('Custom Pattern', 'carriar'),
        'dependency' => array( 'theme_layout_width_container|theme_layout_bg_type|theme_layout_bg_pattern_custom-pattern', '==|==|==', 'true|bg-pattern|true' ),
        'info' => __('Select your custom background pattern. <br />Note, background pattern image will be repeat in all x and y axis. So, please consider all repeatable area will perfectly fit your custom patterns.', 'carriar'),
      ),
      array(
        'id'      => 'theme_layout_bg',
        'type'    => 'background',
        'title'   => esc_html__('Background', 'carriar'),
        'dependency' => array( 'theme_layout_width_container|theme_layout_bg_type', '==|==', 'true|bg-image' ),
      ),

    ), // end: fields

  );

  // ------------------------------
  // Header Sections
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_header_tab',
    'title'    => esc_html__('Header Settings', 'carriar'),
    'icon'     => 'fa fa-header',
    'sections' => array(

      // header design tab
      array(
        'name'     => 'header_design_tab',
        'title'    => esc_html__('Design', 'carriar'),
        'icon'     => 'fa fa-magic',
        'fields'   => array(

          // Header Select
          array(
            'id'           => 'select_header_design',
            'type'         => 'select',
            'title'        => esc_html__('Select Header Design', 'carriar'),
            'options'      => $headers,
            'attributes' => array(
              'data-depend-id' => 'header_design',
            ),
            'radio'        => true,
            'default'   => 'default',
            'info' => esc_html__('Select your header design, following options will may differ based on your selection of header design.', 'carriar'),
          ),
          // Header Select

          // Extra's
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Extra\'s', 'carriar'),
          ),
          array(
            'id'    => 'sticky_header',
            'type'  => 'switcher',
            'title' => esc_html__('Sticky Header', 'carriar'),
            'info' => esc_html__('Turn On if you want your naviagtion bar on sticky.', 'carriar'),
            'default' => true,
          ),
          array(
            'id'    => 'carriar_cart_widget',
            'type'  => 'switcher',
            'title' => esc_html__('Header Cart', 'carriar'),
            'info' => esc_html__('Turn On if you want to Show Header Cart .', 'carriar'),
            'default' => false,
          ),
          array(
            'id'    => 'carriar_header_search',
            'type'  => 'switcher',
            'title' => esc_html__('Header Search', 'carriar'),
            'info' => esc_html__('Turn On if you want to Hide Header Search .', 'carriar'),
            'default' => false,
          ),
          array(
            'id'    => 'carriar_menu_cta',
            'type'  => 'switcher',
            'title' => esc_html__('Header CTA', 'carriar'),
            'info' => esc_html__('Turn On if you want to Show Header CTA .', 'carriar'),
            'default' => false,
          ),
          array(
            'id'    => 'header_cta_text',
            'type'  => 'text',
            'title' => esc_html__('Header CTA Text', 'carriar'),
            'info' => esc_html__('Write Header CTA Text here.', 'carriar'),
            'type'        => 'text',
            'default' => 'Free Consulting',
            'dependency'  => array('carriar_menu_cta', '==', true),
          ),
          array(
            'id'    => 'header_cta_link',
            'type'  => 'text',
            'title' => esc_html__('Header CTA Link', 'carriar'),
            'info' => esc_html__('Write Header CTA Link here.', 'carriar'),
            'type'        => 'text',
            'default' => '#',
            'dependency'  => array('carriar_menu_cta', '==', true),
          ),
        )
      ),

      // header top bar
      array(
        'name'     => 'header_top_bar_tab',
        'title'    => esc_html__('Top Bar', 'carriar'),
        'icon'     => 'fa fa-minus',
        'fields'   => array(

          array(
            'id'          => 'top_bar',
            'type'        => 'switcher',
            'title'       => esc_html__('Hide Top Bar', 'carriar'),
            'on_text'     => esc_html__('Yes', 'carriar'),
            'off_text'    => esc_html__('No', 'carriar'),
            'default'     => true,
          ),
          array(
            'id'          => 'top_left',
            'title'       => esc_html__('Top left Block', 'carriar'),
            'desc'        => esc_html__('Top bar left block.', 'carriar'),
            'type'        => 'textarea',
            'shortcode'   => true,
            'dependency'  => array('top_bar', '==', false),
          ),
          array(
            'id'          => 'top_right',
            'title'       => esc_html__('Top Right Block', 'carriar'),
            'desc'        => esc_html__('Top bar right block.', 'carriar'),
            'type'        => 'textarea',
            'shortcode'   => true,
            'dependency'  => array('top_bar', '==', false),
          ),
        )
      ),

      // header banner
      array(
        'name'     => 'header_banner_tab',
        'title'    => esc_html__('Title Bar (or) Banner', 'carriar'),
        'icon'     => 'fa fa-bullhorn',
        'fields'   => array(

          // Title Area
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Title Area', 'carriar')
          ),
          array(
            'id'      => 'need_title_bar',
            'type'    => 'switcher',
            'title'   => esc_html__('Title Bar ?', 'carriar'),
            'label'   => esc_html__('If you want to Hide title bar in your sub-pages, please turn this ON.', 'carriar'),
            'default'    => false,
          ),
          array(
            'id'             => 'title_bar_padding',
            'type'           => 'select',
            'title'          => esc_html__('Padding Spaces Top & Bottom', 'carriar'),
            'options'        => array(
              'padding-default' => esc_html__('Default Spacing', 'carriar'),
              'padding-custom' => esc_html__('Custom Padding', 'carriar'),
            ),
            'dependency'   => array( 'need_title_bar', '==', 'false' ),
          ),
          array(
            'id'             => 'titlebar_top_padding',
            'type'           => 'text',
            'title'          => esc_html__('Padding Top', 'carriar'),
            'attributes' => array(
              'placeholder'     => '100px',
            ),
            'dependency'   => array( 'title_bar_padding', '==', 'padding-custom' ),
          ),
          array(
            'id'             => 'titlebar_bottom_padding',
            'type'           => 'text',
            'title'          => esc_html__('Padding Bottom', 'carriar'),
            'attributes' => array(
              'placeholder'     => '100px',
            ),
            'dependency'   => array( 'title_bar_padding', '==', 'padding-custom' ),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Background Options', 'carriar'),
            'dependency' => array( 'need_title_bar', '==', 'false' ),
          ),
          array(
            'id'      => 'titlebar_bg_overlay_color',
            'type'    => 'color_picker',
            'title'   => esc_html__('Overlay Color', 'carriar'),
            'dependency' => array( 'need_title_bar', '==', 'false' ),
          ),
          array(
            'id'    => 'title_color',
            'type'  => 'color_picker',
            'title' => esc_html__('Title Color', 'carriar'),
            'dependency'   => array('banner_type', '==', 'default-title'),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Breadcrumbs', 'carriar'),
          ),
         array(
            'id'      => 'need_breadcrumbs',
            'type'    => 'switcher',
            'title'   => esc_html__('Hide Breadcrumbs', 'carriar'),
            'label'   => esc_html__('If you want to hide breadcrumbs in your banner, please turn this ON.', 'carriar'),
            'default'    => false,
          ),
        )
      ),

    ),
  );

  // ------------------------------
  // Footer Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'footer_section',
    'title'    => esc_html__('Footer Settings', 'carriar'),
    'icon'     => 'fa fa-tasks',
    'sections' => array(

      // footer widgets
      array(
        'name'     => 'footer_widgets_tab',
        'title'    => esc_html__('Widget Area', 'carriar'),
        'icon'     => 'fa fa-th',
        'fields'   => array(
          array(
            'id'           => 'select_footer_design',
            'type'         => 'select',
            'title'        => esc_html__('Select Footer Design', 'carriar'),
            'options'      => $footers,
            'attributes' => array(
              'data-depend-id' => 'footer_design',
            ),
            'radio'        => true,
            'default'   => 'default',
            'info' => esc_html__('Select your footer design, following options will may differ based on your selection of footer design.', 'carriar'),
          ),
          // Footer Widget Block
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Footer Widget Block', 'carriar')
          ),
          array(
            'id'    => 'footer_widget_block',
            'type'  => 'switcher',
            'title' => esc_html__('Enable Widget Block', 'carriar'),
            'info' => __('If you turn this ON, then Goto : Appearance > Widgets. There you can see <strong>Footer Widget 1,2,3 or 4</strong> Widget Area, add your widgets there.', 'carriar'),
            'default' => true,
          ),
          array(
            'id'    => 'footer_widget_layout',
            'type'  => 'image_select',
            'title' => esc_html__('Widget Layouts', 'carriar'),
            'info' => esc_html__('Choose your footer widget theme-layouts.', 'carriar'),
            'default' => 4,
            'options' => array(
              1   => CARRIAR_CS_IMAGES . '/footer/footer-1.png',
              2   => CARRIAR_CS_IMAGES . '/footer/footer-2.png',
              3   => CARRIAR_CS_IMAGES . '/footer/footer-3.png',
              4   => CARRIAR_CS_IMAGES . '/footer/footer-4.png',
              5   => CARRIAR_CS_IMAGES . '/footer/footer-5.png',
              6   => CARRIAR_CS_IMAGES . '/footer/footer-6.png',
              7   => CARRIAR_CS_IMAGES . '/footer/footer-7.png',
              8   => CARRIAR_CS_IMAGES . '/footer/footer-8.png',
              9   => CARRIAR_CS_IMAGES . '/footer/footer-9.png',
            ),
            'radio'       => true,
            'dependency'  => array('footer_widget_block', '==', true),
          ),
           array(
            'id'    => 'carriar_ft_bg',
            'type'  => 'image',
            'title' => esc_html__('Footer Background', 'carriar'),
            'info'  => esc_html__('Upload your footer background.', 'carriar'),
            'add_title' => esc_html__('footer background', 'carriar'),
            'dependency'  => array('footer_widget_block', '==', true),
          ),

        )
      ),

      // footer copyright
      array(
        'name'     => 'footer_copyright_tab',
        'title'    => esc_html__('Copyright Bar', 'carriar'),
        'icon'     => 'fa fa-copyright',
        'fields'   => array(

          // Copyright
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Copyright Layout', 'carriar'),
          ),
         array(
            'id'    => 'hide_copyright',
            'type'  => 'switcher',
            'title' => esc_html__('Hide Copyright?', 'carriar'),
            'default' => false,
            'on_text' => esc_html__('Yes', 'carriar'),
            'off_text' => esc_html__('No', 'carriar'),
            'label' => esc_html__('Yes, do it!', 'carriar'),
          ),
          array(
            'id'    => 'footer_copyright_layout',
            'type'  => 'image_select',
            'title' => esc_html__('Select Copyright Layout', 'carriar'),
            'info' => esc_html__('In above image, blue box is copyright text and yellow box is secondary text.', 'carriar'),
            'default'      => 'copyright-3',
            'options'      => array(
              'copyright-1'    => CARRIAR_CS_IMAGES .'/footer/copyright-1.png',
              ),
            'radio'        => true,
            'dependency'     => array('hide_copyright', '!=', true),
          ),
          array(
            'id'    => 'copyright_text',
            'type'  => 'textarea',
            'title' => esc_html__('Copyright Text', 'carriar'),
            'shortcode' => true,
            'dependency' => array('hide_copyright', '!=', true),
            'after'       => 'Helpful shortcodes: [current_year] [home_url] or any shortcode.',
          ),

          // Copyright Another Text
          array(
            'type'    => 'notice',
            'class'   => 'warning cs-carriar-heading',
            'content' => esc_html__('Copyright Secondary Text', 'carriar'),
             'dependency'     => array('hide_copyright', '!=', true),
          ),
          array(
            'id'    => 'secondary_text',
            'type'  => 'textarea',
            'title' => esc_html__('Secondary Text', 'carriar'),
            'shortcode' => true,
            'dependency'     => array('hide_copyright', '!=', true),
          ),

        )
      ),

    ),
  );

  // ------------------------------
  // Design
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_design',
    'title'  => esc_html__('Theme Design', 'carriar'),
    'icon'   => 'fa fa-sliders'
  );

  // ------------------------------
  // color section
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_color_section',
    'title'    => esc_html__('Colors', 'carriar'),
    'icon'     => 'fa fa-eyedropper',
    'fields' => array(

      array(
        'type'    => 'heading',
        'content' => esc_html__('Color Options', 'carriar'),
      ),
      array(
        'type'    => 'subheading',
        'wrap_class' => 'color-tab-content',
        'content' => esc_html__('All color options are available in our theme customizer. The reason of we used customizer options for color section is because, you can choose each part of color from there and see the changes instantly using customizer. Highly customizable colors are in Appearance > Customize', 'carriar'),
      ),

    ),
  );

  // ------------------------------
  // Typography section
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_typo_section',
    'title'    => esc_html__('Typography', 'carriar'),
    'icon'     => 'fa fa-header',
    'fields' => array(

      // Start fields
      array(
        'id'                  => 'typography',
        'type'                => 'group',
        'fields'              => array(
          array(
            'id'              => 'title',
            'type'            => 'text',
            'title'           => esc_html__('Title', 'carriar'),
          ),
          array(
            'id'              => 'selector',
            'type'            => 'textarea',
            'title'           => esc_html__('Selector', 'carriar'),
            'info'           => wp_kses( __('Enter css selectors like : <strong>body, .custom-class</strong>', 'carriar'), array( 'strong' => array() ) ),
          ),
          array(
            'id'              => 'font',
            'type'            => 'typography',
            'title'           => esc_html__('Font Family', 'carriar'),
          ),
          array(
            'id'              => 'size',
            'type'            => 'text',
            'title'           => esc_html__('Font Size', 'carriar'),
          ),
          array(
            'id'              => 'line_height',
            'type'            => 'text',
            'title'           => esc_html__('Line-Height', 'carriar'),
          ),
          array(
            'id'              => 'css',
            'type'            => 'textarea',
            'title'           => esc_html__('Custom CSS', 'carriar'),
          ),
        ),
        'button_title'        => esc_html__('Add New Typography', 'carriar'),
        'accordion_title'     => esc_html__('New Typography', 'carriar'),
      ),

      // Subset
      array(
        'id'                  => 'subsets',
        'type'                => 'select',
        'title'               => esc_html__('Subsets', 'carriar'),
        'class'               => 'chosen',
        'options'             => array(
          'latin'             => 'latin',
          'latin-ext'         => 'latin-ext',
          'cyrillic'          => 'cyrillic',
          'cyrillic-ext'      => 'cyrillic-ext',
          'greek'             => 'greek',
          'greek-ext'         => 'greek-ext',
          'vietnamese'        => 'vietnamese',
          'devanagari'        => 'devanagari',
          'khmer'             => 'khmer',
        ),
        'attributes'         => array(
          'data-placeholder' => 'Subsets',
          'multiple'         => 'multiple',
          'style'            => 'width: 200px;'
        ),
        'default'             => array( 'latin' ),
      ),

      array(
        'id'                  => 'font_weight',
        'type'                => 'select',
        'title'               => esc_html__('Font Weights', 'carriar'),
        'class'               => 'chosen',
        'options'             => array(
          '100'   => esc_html__('Thin 100', 'carriar'),
          '100i'  => esc_html__('Thin 100 Italic', 'carriar'),
          '200'   => esc_html__('Extra Light 200', 'carriar'),
          '200i'  => esc_html__('Extra Light 200 Italic', 'carriar'),
          '300'   => esc_html__('Light 300', 'carriar'),
          '300i'  => esc_html__('Light 300 Italic', 'carriar'),
          '400'   => esc_html__('Regular 400', 'carriar'),
          '400i'  => esc_html__('Regular 400 Italic', 'carriar'),
          '500'   => esc_html__('Medium 500', 'carriar'),
          '500i'  => esc_html__('Medium 500 Italic', 'carriar'),
          '600'   => esc_html__('Semi Bold 600', 'carriar'),
          '600i'  => esc_html__('Semi Bold 600 Italic', 'carriar'),
          '700'   => esc_html__('Bold 700', 'carriar'),
          '700i'  => esc_html__('Bold 700 Italic', 'carriar'),
          '800'   => esc_html__('Extra Bold 800', 'carriar'),
          '800i'  => esc_html__('Extra Bold 800 Italic', 'carriar'),
          '900'   => esc_html__('Black 900', 'carriar'),
          '900i'  => esc_html__('Black 900 Italic', 'carriar'),
        ),
        'attributes'         => array(
          'data-placeholder' => esc_html__('Font Weight', 'carriar'),
          'multiple'         => 'multiple',
          'style'            => 'width: 200px;'
        ),
        'default'             => array( '400' ),
      ),

      // Custom Fonts Upload
      array(
        'id'                 => 'font_family',
        'type'               => 'group',
        'title'              => esc_html__('Upload Custom Fonts', 'carriar'),
        'button_title'       => esc_html__('Add New Custom Font', 'carriar'),
        'accordion_title'    => esc_html__('Adding New Font', 'carriar'),
        'accordion'          => true,
        'desc'               => esc_html__('It is simple. Only add your custom fonts and click to save. After you can check "Font Family" selector. Do not forget to Save!', 'carriar'),
        'fields'             => array(

          array(
            'id'             => 'name',
            'type'           => 'text',
            'title'          => esc_html__('Font-Family Name', 'carriar'),
            'attributes'     => array(
              'placeholder'  => esc_html__('for eg. Arial', 'carriar')
            ),
          ),

          array(
            'id'             => 'ttf',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .ttf <small><i>(optional)</i></small>', 'carriar'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'carriar'),
              'button_title' => wp_kses(__('Upload <i>.ttf</i>', 'carriar'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'eot',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .eot <small><i>(optional)</i></small>', 'carriar'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'carriar'),
              'button_title' => wp_kses(__('Upload <i>.eot</i>', 'carriar'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'otf',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .otf <small><i>(optional)</i></small>', 'carriar'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'carriar'),
              'button_title' => wp_kses(__('Upload <i>.otf</i>', 'carriar'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'woff',
            'type'           => 'upload',
            'title'          => wp_kses(__('Upload .woff <small><i>(optional)</i></small>', 'carriar'), array( 'small' => array(), 'i' => array() )),
            'settings'       => array(
              'upload_type'  => 'font',
              'insert_title' => esc_html__('Use this Font-Format', 'carriar'),
              'button_title' =>wp_kses(__('Upload <i>.woff</i>', 'carriar'), array( 'i' => array() )),
            ),
          ),

          array(
            'id'             => 'css',
            'type'           => 'textarea',
            'title'          => wp_kses(__('Extra CSS Style <small><i>(optional)</i></small>', 'carriar'), array( 'small' => array(), 'i' => array() )),
            'attributes'     => array(
              'placeholder'  => esc_html__('for eg. font-weight: normal;', 'carriar'),
            ),
          ),

        ),
      ),
      // End All field

    ),
  );

  // ------------------------------
  // Pages
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_pages',
    'title'  => esc_html__('Custom Pages', 'carriar'),
    'icon'   => 'fa fa-folder-open-o'
  );


  // ------------------------------
  // Service Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'service_section',
    'title'    => esc_html__('Service Settings', 'carriar'),
    'icon'     => 'fa fa-server',
    'fields' => array(

      // service name change
      array(
        'type'    => 'notice',
        'class'   => 'info cs-tmx-heading',
        'content' => esc_html__('Name Change', 'carriar')
      ),
      array(
        'id'      => 'theme_service_name',
        'type'    => 'text',
        'title'   => esc_html__('Service Name', 'carriar'),
        'attributes'     => array(
          'placeholder'  => 'Service'
        ),
      ),
      array(
        'id'      => 'theme_service_slug',
        'type'    => 'text',
        'title'   => esc_html__('Service Slug', 'carriar'),
        'attributes'     => array(
          'placeholder'  => 'service-item'
        ),
      ),
      array(
        'id'      => 'theme_service_cat_slug',
        'type'    => 'text',
        'title'   => esc_html__('Service Category Slug', 'carriar'),
        'attributes'     => array(
          'placeholder'  => 'service-category'
        ),
      ),
      array(
        'type'    => 'notice',
        'class'   => 'danger',
        'content' => __('<strong>Important</strong>: Please do not set service slug and page slug as same. It\'ll not work.', 'carriar')
      ),
      // Service Start
      array(
        'type'    => 'notice',
        'class'   => 'info cs-carriar-heading',
        'content' => esc_html__('Service Single', 'carriar')
      ),
      array(
          'id'             => 'service_sidebar_position',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Position', 'carriar'),
          'options'        => array(
            'sidebar-right' => esc_html__('Right', 'carriar'),
            'sidebar-left' => esc_html__('Left', 'carriar'),
            'sidebar-hide' => esc_html__('Hide', 'carriar'),
          ),
          'default_option' => 'Select sidebar position',
          'info'          => esc_html__('Default option : Right', 'carriar'),
        ),
        array(
          'id'             => 'single_service_widget',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Widget', 'carriar'),
          'options'        => carriar_registered_sidebars(),
          'default_option' => esc_html__('Select Widget', 'carriar'),
          'dependency'     => array('service_sidebar_position', '!=', 'sidebar-hide'),
          'info'          => esc_html__('Default option : Main Widget Area', 'carriar'),
        ),
        array(
          'id'    => 'service_comment_form',
          'type'  => 'switcher',
          'title' => esc_html__('Comment Area/Form', 'carriar'),
          'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this OFF.', 'carriar'),
          'default' => true,
        ),
    ),
  );

  
  // ------------------------------
  // Project Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'project_section',
    'title'    => esc_html__('Project Settings', 'carriar'),
    'icon'     => 'fa fa-medkit',
    'fields' => array(

      // project name change
      array(
        'type'    => 'notice',
        'class'   => 'info cs-tmx-heading',
        'content' => esc_html__('Name Change', 'carriar')
      ),
      array(
        'id'      => 'theme_project_name',
        'type'    => 'text',
        'title'   => esc_html__('Project Name', 'carriar'),
        'attributes'     => array(
          'placeholder'  => 'Project'
        ),
      ),
      array(
        'id'      => 'theme_project_slug',
        'type'    => 'text',
        'title'   => esc_html__('Project Slug', 'carriar'),
        'attributes'     => array(
          'placeholder'  => 'project-item'
        ),
      ),
      array(
        'id'      => 'theme_project_cat_slug',
        'type'    => 'text',
        'title'   => esc_html__('Project Category Slug', 'carriar'),
        'attributes'     => array(
          'placeholder'  => 'project-category'
        ),
      ),
      array(
        'type'    => 'notice',
        'class'   => 'danger',
        'content' => __('<strong>Important</strong>: Please do not set project slug and page slug as same. It\'ll not work.', 'carriar')
      ),

      // Project Start
      array(
        'type'    => 'notice',
        'class'   => 'info cs-carriar-heading',
        'content' => esc_html__('Project Single', 'carriar')
      ),
      array(
          'id'             => 'project_sidebar_position',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Position', 'carriar'),
          'options'        => array(
            'sidebar-right' => esc_html__('Right', 'carriar'),
            'sidebar-left' => esc_html__('Left', 'carriar'),
            'sidebar-hide' => esc_html__('Hide', 'carriar'),
          ),
          'default_option' => 'Select sidebar position',
          'info'          => esc_html__('Default option : Right', 'carriar'),
        ),
        array(
          'id'             => 'single_project_widget',
          'type'           => 'select',
          'title'          => esc_html__('Sidebar Widget', 'carriar'),
          'options'        => carriar_registered_sidebars(),
          'default_option' => esc_html__('Select Widget', 'carriar'),
          'dependency'     => array('project_sidebar_position', '!=', 'sidebar-hide'),
          'info'          => esc_html__('Default option : Main Widget Area', 'carriar'),
        ),
        array(
          'id'    => 'project_comment_form',
          'type'  => 'switcher',
          'title' => esc_html__('Comment Area/Form', 'carriar'),
          'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this OFF.', 'carriar'),
          'default' => true,
        ),
    ),
  );

  // ------------------------------
  // Blog Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'blog_section',
    'title'    => esc_html__('Blog Settings', 'carriar'),
    'icon'     => 'fa fa-newspaper-o',
    'sections' => array(

      // blog general section
      array(
        'name'     => 'blog_general_tab',
        'title'    => esc_html__('General', 'carriar'),
        'icon'     => 'fa fa-cog',
        'fields'   => array(

          // Layout
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Layout', 'carriar')
          ),
          array(
            'id'             => 'blog_sidebar_position',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Position', 'carriar'),
            'options'        => array(
              'sidebar-right' => esc_html__('Right', 'carriar'),
              'sidebar-left' => esc_html__('Left', 'carriar'),
              'sidebar-hide' => esc_html__('Hide', 'carriar'),
            ),
            'default_option' => 'Select sidebar position',
            'help'          => esc_html__('This style will apply, default blog pages - Like : Archive, Category, Tags, Search & Author.', 'carriar'),
            'info'          => esc_html__('Default option : Right', 'carriar'),
          ),
          array(
            'id'             => 'blog_widget',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Widget', 'carriar'),
            'options'        => carriar_registered_sidebars(),
            'default_option' => esc_html__('Select Widget', 'carriar'),
            'dependency'     => array('blog_sidebar_position', '!=', 'sidebar-hide'),
            'info'          => esc_html__('Default option : Main Widget Area', 'carriar'),
          ),
          // Layout
          // Global Options
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Global Options', 'carriar')
          ),
          array(
            'id'         => 'theme_exclude_categories',
            'type'       => 'checkbox',
            'title'      => esc_html__('Exclude Categories', 'carriar'),
            'info'      => esc_html__('Select categories you want to exclude from blog page.', 'carriar'),
            'options'    => 'categories',
          ),
          array(
            'id'      => 'theme_blog_excerpt',
            'type'    => 'text',
            'title'   => esc_html__('Excerpt Length', 'carriar'),
            'info'   => esc_html__('Blog short content length, in blog listing pages.', 'carriar'),
            'default' => '55',
          ),
          array(
            'id'      => 'theme_metas_hide',
            'type'    => 'checkbox',
            'title'   => esc_html__('Meta\'s to hide', 'carriar'),
            'info'    => esc_html__('Check items you want to hide from blog/post meta field.', 'carriar'),
            'class'      => 'horizontal',
            'options'    => array(
              'category'   => esc_html__('Category', 'carriar'),
              'date'    => esc_html__('Date', 'carriar'),
              'author'     => esc_html__('Author', 'carriar'),
              'comments'      => esc_html__('Comments', 'carriar'),
              'Tag'      => esc_html__('Tag', 'carriar'),
            ),
            // 'default' => '30',
          ),
          // End fields

        )
      ),

      // blog single section
      array(
        'name'     => 'blog_single_tab',
        'title'    => esc_html__('Single', 'carriar'),
        'icon'     => 'fa fa-sticky-note',
        'fields'   => array(

          // Start fields
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Enable / Disable', 'carriar')
          ),
          array(
            'id'    => 'single_featured_image',
            'type'  => 'switcher',
            'title' => esc_html__('Featured Image', 'carriar'),
            'info' => esc_html__('If need to hide featured image from single blog post page, please turn this OFF.', 'carriar'),
            'default' => true,
          ),
           array(
            'id'    => 'single_author_info',
            'type'  => 'switcher',
            'title' => esc_html__('Author Info', 'carriar'),
            'info' => esc_html__('If need to hide author info on single blog page, please turn this On.', 'carriar'),
            'default' => false,
          ),
          array(
            'id'    => 'single_share_option',
            'type'  => 'switcher',
            'title' => esc_html__('Share Option', 'carriar'),
            'info' => esc_html__('If need to hide share option on single blog page, please turn this OFF.', 'carriar'),
            'default' => true,
          ),
          array(
            'id'    => 'single_comment_form',
            'type'  => 'switcher',
            'title' => esc_html__('Comment Area/Form ?', 'carriar'),
            'info' => esc_html__('If need to hide comment area and that form on single blog page, please turn this On.', 'carriar'),
            'default' => false,
          ),
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Sidebar', 'carriar')
          ),
          array(
            'id'             => 'single_sidebar_position',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Position', 'carriar'),
            'options'        => array(
              'sidebar-right' => esc_html__('Right', 'carriar'),
              'sidebar-left' => esc_html__('Left', 'carriar'),
              'sidebar-hide' => esc_html__('Hide', 'carriar'),
            ),
            'default_option' => 'Select sidebar position',
            'info'          => esc_html__('Default option : Right', 'carriar'),
          ),
          array(
            'id'             => 'single_blog_widget',
            'type'           => 'select',
            'title'          => esc_html__('Sidebar Widget', 'carriar'),
            'options'        => carriar_registered_sidebars(),
            'default_option' => esc_html__('Select Widget', 'carriar'),
            'dependency'     => array('single_sidebar_position', '!=', 'sidebar-hide'),
            'info'          => esc_html__('Default option : Main Widget Area', 'carriar'),
          ),
          // End fields

        )
      ),

    ),
  );

if (class_exists( 'WooCommerce' )){
  // ------------------------------
  // WooCommerce Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'woocommerce_section',
    'title'    => esc_html__('WooCommerce', 'carriar'),
    'icon'     => 'fa fa-shopping-basket',
    'fields' => array(

      // Start fields
      array(
        'type'    => 'notice',
        'class'   => 'info cs-carriar-heading',
        'content' => esc_html__('Layout', 'carriar')
      ),
     array(
        'id'             => 'woo_product_columns',
        'type'           => 'select',
        'title'          => esc_html__('Product Column', 'carriar'),
        'options'        => array(
          2 => esc_html__('Two Column', 'carriar'),
          3 => esc_html__('Three Column', 'carriar'),
          4 => esc_html__('Four Column', 'carriar'),
        ),
        'default_option' => esc_html__('Select Product Columns', 'carriar'),
        'help'          => esc_html__('This style will apply, default woocommerce shop and archive pages.', 'carriar'),
      ),
      array(
        'id'             => 'woo_sidebar_position',
        'type'           => 'select',
        'title'          => esc_html__('Sidebar Position', 'carriar'),
        'options'        => array(
          'right-sidebar' => esc_html__('Right', 'carriar'),
          'left-sidebar' => esc_html__('Left', 'carriar'),
          'sidebar-hide' => esc_html__('Hide', 'carriar'),
        ),
        'default_option' => esc_html__('Select sidebar position', 'carriar'),
        'info'          => esc_html__('Default option : Right', 'carriar'),
      ),
      array(
        'id'             => 'woo_widget',
        'type'           => 'select',
        'title'          => esc_html__('Sidebar Widget', 'carriar'),
        'options'        => carriar_registered_sidebars(),
        'default_option' => esc_html__('Select Widget', 'carriar'),
        'dependency'     => array('woo_sidebar_position', '!=', 'sidebar-hide'),
        'info'          => esc_html__('Default option : Shop Page', 'carriar'),
      ),

      array(
        'type'    => 'notice',
        'class'   => 'info cs-carriar-heading',
        'content' => esc_html__('Listing', 'carriar')
      ),
      array(
        'id'      => 'theme_woo_limit',
        'type'    => 'text',
        'title'   => esc_html__('Product Limit', 'carriar'),
        'info'   => esc_html__('Enter the number value for per page products limit.', 'carriar'),
      ),
      // End fields

      // Start fields
      array(
        'type'    => 'notice',
        'class'   => 'info cs-carriar-heading',
        'content' => esc_html__('Single Product', 'carriar')
      ),
      array(
        'id'             => 'woo_related_limit',
        'type'           => 'text',
        'title'          => esc_html__('Related Products Limit', 'carriar'),
      ),
      array(
        'id'    => 'woo_single_upsell',
        'type'  => 'switcher',
        'title' => esc_html__('You May Also Like', 'carriar'),
        'info' => esc_html__('If you don\'t want \'You May Also Like\' products in single product page, please turn this ON.', 'carriar'),
        'default' => false,
      ),
      array(
        'id'    => 'woo_single_related',
        'type'  => 'switcher',
        'title' => esc_html__('Related Products', 'carriar'),
        'info' => esc_html__('If you don\'t want \'Related Products\' in single product page, please turn this ON.', 'carriar'),
        'default' => false,
      ),
      // End fields

    ),
  );
}

  // ------------------------------
  // Extra Pages
  // ------------------------------
  $options[]   = array(
    'name'     => 'theme_extra_pages',
    'title'    => esc_html__('404 & Maintenance', 'carriar'),
    'icon'     => 'fa fa-cogs',
    'sections' => array(

      // error 404 page
      array(
        'name'     => 'error_page_section',
        'title'    => esc_html__('404 Page', 'carriar'),
        'icon'     => 'fa fa-exclamation-triangle',
        'fields'   => array(

          // Start 404 Page
          array(
            'id'    => 'error_heading',
            'type'  => 'text',
            'title' => esc_html__('404 Page Heading', 'carriar'),
            'info'  => esc_html__('Enter 404 page heading.', 'carriar'),
          ),
          array(
            'id'    => 'error_subheading',
            'type'  => 'textarea',
            'title' => esc_html__('404 Page Sub Heading', 'carriar'),
            'info'  => esc_html__('Enter 404 page Sub heading.', 'carriar'),
          ),
          array(
            'id'    => 'error_page_content',
            'type'  => 'textarea',
            'title' => esc_html__('404 Page Content', 'carriar'),
            'info'  => esc_html__('Enter 404 page content.', 'carriar'),
            'shortcode' => true,
          ),
          array(
            'id'    => 'error_btn_text',
            'type'  => 'text',
            'title' => esc_html__('Button Text', 'carriar'),
            'info'  => esc_html__('Enter BACK TO HOME button text. If you want to change it.', 'carriar'),
          ),
          // End 404 Page

        ) // end: fields
      ), // end: fields section

      // maintenance mode page
      array(
        'name'     => 'maintenance_mode_section',
        'title'    => esc_html__('Maintenance Mode', 'carriar'),
        'icon'     => 'fa fa-hourglass-half',
        'fields'   => array(

          // Start Maintenance Mode
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('If you turn this ON : Only Logged in users will see your pages. All other visiters will see, selected page of : <strong>Maintenance Mode Page</strong>', 'carriar')
          ),
          array(
            'id'             => 'enable_maintenance_mode',
            'type'           => 'switcher',
            'title'          => esc_html__('Maintenance Mode', 'carriar'),
            'default'        => false,
          ),
          array(
            'id'             => 'maintenance_mode_page',
            'type'           => 'select',
            'title'          => esc_html__('Maintenance Mode Page', 'carriar'),
            'options'        => 'pages',
            'default_option' => esc_html__('Select a page', 'carriar'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          array(
            'id'             => 'maintenance_mode_title',
            'type'           => 'text',
            'title'          => esc_html__('Maintenance Mode Text', 'carriar'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          array(
            'id'             => 'maintenance_mode_text',
            'type'           => 'textarea',
            'title'          => esc_html__('Maintenance Mode Text', 'carriar'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          array(
            'id'             => 'maintenance_mode_bg',
            'type'           => 'background',
            'title'          => esc_html__('Page Background', 'carriar'),
            'dependency'   => array( 'enable_maintenance_mode', '==', 'true' ),
          ),
          // End Maintenance Mode

        ) // end: fields
      ), // end: fields section

    )
  );

  // ------------------------------
  // Advanced
  // ------------------------------
  $options[] = array(
    'name'   => 'theme_advanced',
    'title'  => esc_html__('Advanced Settings', 'carriar'),
    'icon'   => 'fa fa-cog'
  );

  // ------------------------------
  // Misc Section
  // ------------------------------
  $options[]   = array(
    'name'     => 'misc_section',
    'title'    => esc_html__('Extra Settings', 'carriar'),
    'icon'     => 'fa fa-reorder',
    'sections' => array(

      // custom sidebar section
      array(
        'name'     => 'custom_sidebar_section',
        'title'    => esc_html__('Custom Sidebar', 'carriar'),
        'icon'     => 'fa fa-reorder',
        'fields'   => array(

          // start fields
          array(
            'id'              => 'custom_sidebar',
            'title'           => esc_html__('Sidebars', 'carriar'),
            'desc'            => esc_html__('Go to Appearance -> Widgets after create sidebars', 'carriar'),
            'type'            => 'group',
            'fields'          => array(
              array(
                'id'          => 'sidebar_name',
                'type'        => 'text',
                'title'       => esc_html__('Sidebar Name', 'carriar'),
              ),
              array(
                'id'          => 'sidebar_desc',
                'type'        => 'text',
                'title'       => esc_html__('Custom Description', 'carriar'),
              )
            ),
            'accordion'       => true,
            'button_title'    => esc_html__('Add New Sidebar', 'carriar'),
            'accordion_title' => esc_html__('New Sidebar', 'carriar'),
          ),
          // end fields

        )
      ),
      // custom sidebar section

      // Custom CSS/JS
      array(
        'name'        => 'custom_css_js_section',
        'title'       => esc_html__('Custom Codes', 'carriar'),
        'icon'        => 'fa fa-code',

        // begin: fields
        'fields'      => array(
          // Start Custom CSS/JS
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Custom JS', 'carriar')
          ),
          array(
            'id'             => 'theme_custom_js',
            'type'           => 'textarea',
            'attributes' => array(
              'rows'     => 10,
              'placeholder'     => esc_html__('Enter your JS code here...', 'carriar'),
            ),
          ),
          // End Custom CSS/JS

        ) // end: fields
      ),

      // Translation
      array(
        'name'        => 'theme_translation_section',
        'title'       => esc_html__('Translation', 'carriar'),
        'icon'        => 'fa fa-language',

        // begin: fields
        'fields'      => array(

          // Start Translation
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Common Texts', 'carriar')
          ),
          array(
            'id'          => 'read_more_text',
            'type'        => 'text',
            'title'       => esc_html__('Read More Text', 'carriar'),
          ),
          array(
            'id'          => 'view_more_text',
            'type'        => 'text',
            'title'       => esc_html__('View More Text', 'carriar'),
          ),
          array(
            'id'          => 'share_text',
            'type'        => 'text',
            'title'       => esc_html__('Share Text', 'carriar'),
          ),
          array(
            'id'          => 'share_on_text',
            'type'        => 'text',
            'title'       => esc_html__('Share On Tooltip Text', 'carriar'),
          ),
          array(
            'id'          => 'author_text',
            'type'        => 'text',
            'title'       => esc_html__('Author Text', 'carriar'),
          ),
          array(
            'id'          => 'post_comment_text',
            'type'        => 'text',
            'title'       => esc_html__('Post Comment Text [Submit Button]', 'carriar'),
          ),
          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('WooCommerce', 'carriar')
          ),
          array(
            'id'          => 'add_to_cart_text',
            'type'        => 'text',
            'title'       => esc_html__('Add to Cart Text', 'carriar'),
          ),
          array(
            'id'          => 'details_text',
            'type'        => 'text',
            'title'       => esc_html__('Details Text', 'carriar'),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Pagination', 'carriar')
          ),
          array(
            'id'          => 'older_post',
            'type'        => 'text',
            'title'       => esc_html__('Older Posts Text', 'carriar'),
          ),
          array(
            'id'          => 'newer_post',
            'type'        => 'text',
            'title'       => esc_html__('Newer Posts Text', 'carriar'),
          ),

          array(
            'type'    => 'notice',
            'class'   => 'info cs-carriar-heading',
            'content' => esc_html__('Single Portfolio Pagination', 'carriar')
          ),
          array(
            'id'          => 'prev_port',
            'type'        => 'text',
            'title'       => esc_html__('Prev Case Text', 'carriar'),
          ),
          array(
            'id'          => 'next_port',
            'type'        => 'text',
            'title'       => esc_html__('Next Case Text', 'carriar'),
          ),
          // End Translation

        ) // end: fields
      ),

    ),
  );

  
  // ------------------------------
  // backup                       -
  // ------------------------------
  $options[]   = array(
    'name'     => 'backup_section',
    'title'    => 'Backup',
    'icon'     => 'fa fa-shield',
    'fields'   => array(

      array(
        'type'    => 'notice',
        'class'   => 'warning',
        'content' => esc_html__('You can save your current options. Download a Backup and Import.', 'carriar'),
      ),

      array(
        'type'    => 'backup',
      ),

    )
  );

  return $options;

}
add_filter( 'cs_framework_options', 'carriar_options' );