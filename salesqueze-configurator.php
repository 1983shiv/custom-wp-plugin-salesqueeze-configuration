<?php
/**
 * Plugin Name: Salesqueze Configurator Embed
 * Description: Embed Salesqueze 3D configurator via shortcode and custom CSS for medium/large devices.
 * Version: 1.0
 * Author: Ninjatech Team
 */

// === Shortcode to render configurator ===
function sq_configurator_shortcode($atts) {
    $a = shortcode_atts(array(
        'nfid'     => 'g8hoymwhqtdcoysd7uxyu',
        'lang'     => 'en',
        'consents' => 'accept-functional-only',
        'height'   => '700px',
        'layout'   => 'horizontal', // horizontal or vertical
    ), $atts);

    $nfid     = esc_attr($a['nfid']);
    $lang     = esc_attr($a['lang']);
    $consents = esc_attr($a['consents']);
    $height   = esc_attr($a['height']);
    $layout   = esc_attr($a['layout']);

    ob_start();
    ?>
    <div class="salesqueze-wrapper" data-layout="<?php echo $layout; ?>">
        <script src="https://outdoormodularspaces.salesqueze.com/assets/scripts/native-frame.min.js"></script>
        <iframe src="https://outdoormodularspaces.salesqueze.com/<?php echo $lang; ?>/embed?nfid=<?php echo $nfid; ?>&consents=<?php echo $consents; ?>&layout=<?php echo $layout; ?>"
            id="sq_nfid_<?php echo $nfid; ?>"
            class="salesqueze-showroom"
            frameborder="0"
            allowfullscreen="false"
            loading="lazy"></iframe>
        <script>
        (function(w,p,q,i,r){
            if(!w[p]){ w[q]=w[q]||[]; w[q].push([i,r]); }
            else{ w[p](i,r); }
        })(window,"SQ_NativeFrame","_sqnfq","<?php echo $nfid; ?>",true)
        </script>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('sq_configurator', 'sq_configurator_shortcode');

// === Enqueue CSS only for medium/large devices ===
// function sq_configurator_styles() {
//     $css = "
//     @media (min-width: 768px) {
//         .salesqueze-wrapper iframe {
//             width: 220% !important;
//             max-width: 220% !important;
//             margin-left: -180px !important;
//         }
//     }";
//     wp_register_style('sq-configurator-inline', false);
//     wp_enqueue_style('sq-configurator-inline');
//     wp_add_inline_style('sq-configurator-inline', $css);
// }
// add_action('wp_enqueue_scripts', 'sq_configurator_styles');

function sq_configurator_styles() {
    $css = "
    .salesqueze-wrapper {
        position: relative;
        width: 100%;
        min-height: 800px;
        overflow: hidden;
        background: #f5f5f5;
        zoom: 0.67;
        -moz-transform: scale(0.67);
        -moz-transform-origin: 0 0;
    }
    
    .salesqueze-wrapper iframe {
        border: 0;
        display: block;
        width: 100%;
        height: 100%;
    }
    
    /* Mobile devices - stacked layout */
    @media (max-width: 767px) {
        .salesqueze-wrapper {
            min-height: 600px;
            height: 100vh;
            zoom: 1;
            -moz-transform: scale(1);
        }
    }
    
    /* Tablets - zoom out to trigger horizontal layout */
    @media (min-width: 768px) and (max-width: 1199px) {
        .salesqueze-wrapper {
            min-height: 750px;
            height: 1050px;
            max-height: 1050px;
            zoom: 0.67;
            -moz-transform: scale(0.67);
        }
    }
    
    /* Desktop and larger screens */
    @media (min-width: 1200px) {
        .salesqueze-wrapper {
            min-height: 900px;
            height: 1200px;
            max-height: 1200px;
            zoom: 0.75;
            -moz-transform: scale(0.75);
        }
    }
    
    /* Extra large screens */
    @media (min-width: 1600px) {
        .salesqueze-wrapper {
            min-height: 1000px;
            height: 1300px;
            max-height: 1300px;
            zoom: 0.8;
            -moz-transform: scale(0.8);
        }
    }";
    wp_register_style('sq-configurator-inline', false);
    wp_enqueue_style('sq-configurator-inline');
    wp_add_inline_style('sq-configurator-inline', $css);
}
add_action('wp_enqueue_scripts', 'sq_configurator_styles');

// Add custom JavaScript to modify iframe layout
function sq_configurator_scripts() {
    ?>
    <script>
    (function() {
        function adjustIframeLayout() {
            var iframes = document.querySelectorAll('.salesqueze-wrapper iframe');
            iframes.forEach(function(iframe) {
                try {
                    var iframeDoc = iframe.contentDocument || iframe.contentWindow.document;
                    if (iframeDoc && window.innerWidth >= 768) {
                        var style = iframeDoc.createElement('style');
                        style.textContent = `
                            .flex.h-full.flex-col {
                                flex-direction: row !important;
                            }
                            .m-aspect {
                                flex: 0 0 70% !important;
                                max-width: 70% !important;
                                width: 70% !important;
                            }
                            .content-panel-container {
                                flex: 0 0 30% !important;
                                max-width: 30% !important;
                                width: 30% !important;
                            }
                        `;
                        iframeDoc.head.appendChild(style);
                    }
                } catch(e) {
                    console.log('Cannot access iframe content due to CORS policy');
                }
            });
        }
        
        window.addEventListener('load', function() {
            setTimeout(adjustIframeLayout, 1000);
        });
    })();
    </script>
    <?php
}
add_action('wp_footer', 'sq_configurator_scripts');
