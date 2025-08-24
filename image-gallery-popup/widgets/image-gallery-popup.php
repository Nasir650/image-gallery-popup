<?php
namespace ElementorCustom\Widgets;

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Box_Shadow;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Background;

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

class Image_Gallery_Popup extends Widget_Base {

    public function get_name() {
        return 'image-gallery-popup';
    }

    public function get_title() {
        return __('Image Gallery with Popup', 'elementor-custom');
    }

    public function get_icon() {
        return 'eicon-gallery-grid';
    }

    public function get_categories() {
        return ['general'];
    }

    public function get_script_depends() {
        return ['image-gallery-popup-script'];
    }

    public function get_style_depends() {
        return ['image-gallery-popup-style'];
    }

    protected function register_controls() {
        
        // Gallery Content Section
        $this->start_controls_section(
            'gallery_content',
            [
                'label' => __('Gallery Images', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => __('Image', 'elementor-custom'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => __('Title', 'elementor-custom'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Image Title', 'elementor-custom'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => __('Description', 'elementor-custom'),
                'type' => Controls_Manager::TEXT,
                'default' => __('Image description', 'elementor-custom'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'gallery_items',
            [
                'label' => __('Gallery Items', 'elementor-custom'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    ['title' => __('Nature 1', 'elementor-custom'), 'description' => __('Beautiful landscape', 'elementor-custom')],
                    ['title' => __('Nature 2', 'elementor-custom'), 'description' => __('Mountain view', 'elementor-custom')],
                    ['title' => __('Nature 3', 'elementor-custom'), 'description' => __('Forest path', 'elementor-custom')],
                    ['title' => __('Nature 4', 'elementor-custom'), 'description' => __('Waterfall', 'elementor-custom')],
                    ['title' => __('Nature 5', 'elementor-custom'), 'description' => __('Sunset', 'elementor-custom')],
                    ['title' => __('Nature 6', 'elementor-custom'), 'description' => __('Lake view', 'elementor-custom')],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->add_control(
            'visible_items',
            [
                'label' => __('Visible Items', 'elementor-custom'),
                'type' => Controls_Manager::NUMBER,
                'default' => 5,
                'min' => 1,
                'max' => 20,
            ]
        );

        $this->add_control(
            'show_title',
            [
                'label' => __('Show Title', 'elementor-custom'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->add_control(
            'show_description',
            [
                'label' => __('Show Description', 'elementor-custom'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
            ]
        );

        $this->end_controls_section();

        // Layout Section
        $this->start_controls_section(
            'layout_section',
            [
                'label' => __('Layout', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_responsive_control(
            'columns',
            [
                'label' => __('Columns', 'elementor-custom'),
                'type' => Controls_Manager::SELECT,
                'default' => '5',
                'tablet_default' => '3',
                'mobile_default' => '1',
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .gallery-grid' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control(
            'gap',
            [
                'label' => __('Gap', 'elementor-custom'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 24,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .gallery-grid' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'image_height',
            [
                'label' => __('Image Height', 'elementor-custom'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 256,
                ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 500,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .gallery-item img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Popup Settings
        $this->start_controls_section(
            'popup_settings',
            [
                'label' => __('Popup Settings', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'popup_title',
            [
                'label' => __('Popup Title', 'elementor-custom'),
                'type' => Controls_Manager::TEXT,
                'default' => __('All Images', 'elementor-custom'),
            ]
        );

        $this->add_control(
            'more_button_text',
            [
                'label' => __('More Button Text', 'elementor-custom'),
                'type' => Controls_Manager::TEXT,
                'default' => __('View All', 'elementor-custom'),
            ]
        );

        $this->add_responsive_control(
            'popup_columns',
            [
                'label' => __('Popup Columns', 'elementor-custom'),
                'type' => Controls_Manager::SELECT,
                'default' => '4',
                'tablet_default' => '3',
                'mobile_default' => '2',
                'options' => [
                    '2' => '2',
                    '3' => '3',
                    '4' => '4',
                    '5' => '5',
                    '6' => '6',
                ],
                'selectors' => [
                    '{{WRAPPER}} .popup-images' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
                ],
            ]
        );

        $this->add_responsive_control(
            'popup_gap',
            [
                'label' => __('Popup Gap', 'elementor-custom'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 16,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .popup-images' => 'gap: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'popup_image_height',
            [
                'label' => __('Popup Image Height', 'elementor-custom'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 192,
                ],
                'range' => [
                    'px' => [
                        'min' => 100,
                        'max' => 400,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .popup-images img' => 'height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section - Gallery Items
        $this->start_controls_section(
            'gallery_style',
            [
                'label' => __('Gallery Items', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'border_radius',
            [
                'label' => __('Border Radius', 'elementor-custom'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%'],
                'default' => [
                    'top' => 12,
                    'right' => 12,
                    'bottom' => 12,
                    'left' => 12,
                ],
                'selectors' => [
                    '{{WRAPPER}} .gallery-item' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'item_shadow',
                'label' => __('Box Shadow', 'elementor-custom'),
                'selector' => '{{WRAPPER}} .gallery-item',
            ]
        );

        $this->add_group_control(
            Group_Control_Box_Shadow::get_type(),
            [
                'name' => 'item_hover_shadow',
                'label' => __('Hover Box Shadow', 'elementor-custom'),
                'selector' => '{{WRAPPER}} .gallery-item:hover',
            ]
        );

        $this->add_control(
            'content_bg',
            [
                'label' => __('Content Background', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .gallery-item-content' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_responsive_control(
            'content_padding',
            [
                'label' => __('Content Padding', 'elementor-custom'),
                'type' => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', 'em', '%'],
                'default' => [
                    'top' => 16,
                    'right' => 16,
                    'bottom' => 16,
                    'left' => 16,
                ],
                'selectors' => [
                    '{{WRAPPER}} .gallery-item-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Typography Section
        $this->start_controls_section(
            'typography_section',
            [
                'label' => __('Typography', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => __('Title Typography', 'elementor-custom'),
                'selector' => '{{WRAPPER}} .gallery-item h3',
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label' => __('Title Color', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#111827',
                'selectors' => [
                    '{{WRAPPER}} .gallery-item h3' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'description_typography',
                'label' => __('Description Typography', 'elementor-custom'),
                'selector' => '{{WRAPPER}} .gallery-item p',
            ]
        );

        $this->add_control(
            'description_color',
            [
                'label' => __('Description Color', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#6b7280',
                'selectors' => [
                    '{{WRAPPER}} .gallery-item p' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // More Button Style
        $this->start_controls_section(
            'more_button_style',
            [
                'label' => __('More Button', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'more_bg',
            [
                'label' => __('Background Color', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#1f2937',
                'selectors' => [
                    '{{WRAPPER}} .more-images' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'more_text_color',
            [
                'label' => __('Text Color', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .more-count' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'more_count_typography',
                'label' => __('Count Typography', 'elementor-custom'),
                'selector' => '{{WRAPPER}} .more-count span',
            ]
        );

        $this->add_control(
            'more_opacity',
            [
                'label' => __('Image Opacity', 'elementor-custom'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 0.7,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.1,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .more-images img' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Popup Style
        $this->start_controls_section(
            'popup_style',
            [
                'label' => __('Popup Style', 'elementor-custom'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'popup_bg',
            [
                'label' => __('Overlay Background', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => 'rgba(0, 0, 0, 0.9)',
                'selectors' => [
                    '{{WRAPPER}} .gallery-popup' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'popup_title_typography',
                'label' => __('Popup Title Typography', 'elementor-custom'),
                'selector' => '{{WRAPPER}} .popup-content h2',
            ]
        );

        $this->add_control(
            'popup_title_color',
            [
                'label' => __('Popup Title Color', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .popup-content h2' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'close_btn_color',
            [
                'label' => __('Close Button Color', 'elementor-custom'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .close-btn' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'popup_image_radius',
            [
                'label' => __('Image Border Radius', 'elementor-custom'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 8,
                ],
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .popup-images img' => 'border-radius: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $visible_items = $settings['visible_items'];
        $gallery_items = $settings['gallery_items'];
        $total_items = count($gallery_items);
        $remaining = $total_items - $visible_items;
        
        ?>
        <div class="image-gallery-widget">
            <div class="gallery-grid">
                <?php
                foreach ($gallery_items as $index => $item) {
                    if ($index < $visible_items) {
                        ?>
                        <div class="gallery-item">
                            <img src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                            <div class="gallery-item-content">
                                <?php if ($settings['show_title'] === 'yes') : ?>
                                    <h3><?php echo esc_html($item['title']); ?></h3>
                                <?php endif; ?>
                                <?php if ($settings['show_description'] === 'yes') : ?>
                                    <p><?php echo esc_html($item['description']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                }
                
                if ($remaining > 0) {
                    $last_image = isset($gallery_items[$visible_items]) ? $gallery_items[$visible_items]['image']['url'] : '';
                    ?>
                    <div class="more-images gallery-item" onclick="showMoreImages_<?php echo $this->get_id(); ?>()">
                        <img src="<?php echo esc_url($last_image); ?>" alt="More images">
                        <div class="more-count">
                            <span>+<?php echo $remaining; ?></span>
                            <p><?php echo esc_html($settings['more_button_text']); ?></p>
                        </div>
                    </div>
                    <?php
                }
                ?>
            </div>
            
            <!-- Gallery Popup -->
            <div id="galleryPopup_<?php echo $this->get_id(); ?>" class="gallery-popup">
                <div class="popup-content">
                    <span class="close-btn" onclick="closePopup_<?php echo $this->get_id(); ?>()">
                        <span class="fas fa-times">X</span>
                    </span>
                    <h2><?php echo esc_html($settings['popup_title']); ?></h2>
                    <div class="popup-images">
                        <?php foreach ($gallery_items as $item) : ?>
                            <div class="popup-image-item">
                                <img src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr($item['title']); ?>">
                                <div class="popup-image-overlay">
                                    <h3><?php echo esc_html($item['title']); ?></h3>
                                    <p><?php echo esc_html($item['description']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <script>
        function showMoreImages_<?php echo $this->get_id(); ?>() {
            const popup = document.getElementById('galleryPopup_<?php echo $this->get_id(); ?>');
            popup.style.display = 'flex';
            document.body.style.overflow = 'hidden';
        }
        
        function closePopup_<?php echo $this->get_id(); ?>() {
            const popup = document.getElementById('galleryPopup_<?php echo $this->get_id(); ?>');
            popup.style.display = 'none';
            document.body.style.overflow = 'auto';
        }
        
        document.getElementById('galleryPopup_<?php echo $this->get_id(); ?>').addEventListener('click', function(e) {
            if (e.target === this) {
                closePopup_<?php echo $this->get_id(); ?>();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closePopup_<?php echo $this->get_id(); ?>();
            }
        });
        </script>
        <?php
    }

    protected function content_template() {
        ?>
        <#
        var visibleItems = settings.visible_items;
        var totalItems = settings.gallery_items.length;
        var remaining = totalItems - visibleItems;
        #>
        <div class="image-gallery-widget">
            <div class="gallery-grid">
                <# _.each(settings.gallery_items, function(item, index) { #>
                    <# if (index < visibleItems) { #>
                        <div class="gallery-item">
                            <img src="{{ item.image.url }}" alt="{{ item.title }}">
                            <div class="gallery-item-content">
                                <# if (settings.show_title === 'yes') { #>
                                    <h3>{{{ item.title }}}</h3>
                                <# } #>
                                <# if (settings.show_description === 'yes') { #>
                                    <p>{{{ item.description }}}</p>
                                <# } #>
                            </div>
                        </div>
                    <# } #>
                <# }); #>
                
                <# if (remaining > 0) { 
                    var lastImage = settings.gallery_items[visibleItems] ? settings.gallery_items[visibleItems].image.url : '';
                #>
                    <div class="more-images gallery-item">
                        <img src="{{ lastImage }}" alt="More images">
                        <div class="more-count">
                            <span>+{{ remaining }}</span>
                            <p>{{{ settings.more_button_text }}}</p>
                        </div>
                    </div>
                <# } #>
            </div>
        </div>
        <?php
    }
}

// Register Widget
\Elementor\Plugin::instance()->widgets_manager->register(new Image_Gallery_Popup());