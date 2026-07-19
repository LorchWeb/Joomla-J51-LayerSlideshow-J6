<?php

defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$document = $app->getDocument();
$wa       = $document->getWebAssetManager();
$wa->getRegistry()->addExtensionRegistryFile('mod_j51layerslideshow');
$wa->usePreset('mod_j51layerslideshow');

$wa->addInlineScript('
    document.addEventListener("DOMContentLoaded", function() {
        tns({
            container: "#layerslideshow' . (int) $j51_moduleid . '",
            mode: "gallery",
            items: 1,
            slideBy: "page",
            controls: true,
            autoplay: ' . $autoplay . ',
            autoplayTimeout: ' . $autoplaySpeed . ',
            speed: ' . $speed . ',
            controlsContainer: "#layerslideshow' . (int) $j51_moduleid . '-controls",
            autoplayButton: "#layerslideshow' . (int) $j51_moduleid . '-play",
            navContainer: "#layerslideshow' . (int) $j51_moduleid . '-nav"
        });
    });
', ['name' => 'mod_j51layerslideshow.init.' . (int) $j51_moduleid], [], ['mod_j51layerslideshow.tiny-slider']);

if ($j51_header_overlap) {
    $wa->addInlineStyle('
        @media only screen and (min-width: 768px) {
            #container_header,
            .sticky-wrapper {
                position: absolute;
            }
            #container_header,
            .header_row,
            .header_top {
                background-color: transparent;
            }
            .layerslideshow' . (int) $j51_moduleid . ' .info {
                opacity: 0;
                transition: opacity .5s;
            }
        }
    ', ['name' => 'mod_j51layerslideshow.overlap.' . (int) $j51_moduleid]);

    $wa->addInlineScript('
        window.addEventListener("load", setOverlap' . (int) $j51_moduleid . ');
        window.addEventListener("resize", setOverlap' . (int) $j51_moduleid . ');

        function setOverlap' . (int) $j51_moduleid . '() {
            var header = document.getElementById("container_header");
            var nextArrow = document.getElementById("layerslideshow-next-' . (int) $j51_moduleid . '");
            var prevArrow = document.getElementById("layerslideshow-prev-' . (int) $j51_moduleid . '");

            if (!header) {
                return;
            }

            var headerHeight = header.clientHeight;

            if (nextArrow) {
                nextArrow.style.marginTop = ((headerHeight * 0.5) - 20) + "px";
            }

            if (prevArrow) {
                prevArrow.style.marginTop = ((headerHeight * 0.5) - 20) + "px";
            }

            var elements = document.querySelectorAll(".layerslideshow' . (int) $j51_moduleid . ' .info");

            for (var i = 0; i < elements.length; i++) {
                elements[i].style.paddingTop = headerHeight + "px";
                elements[i].style.opacity = "1";
            }
        }
    ', ['name' => 'mod_j51layerslideshow.overlap.' . (int) $j51_moduleid]);
}

$wa->addInlineStyle('
    .layerslideshow' . (int) $j51_moduleid . ' .layerslideshow-title {
        color:' . $j51_title_color . ';
    }
    .layerslideshow' . (int) $j51_moduleid . ' .layerslideshow-caption {
        color:' . $j51_text_color . ';
    }
    .layerslideshow' . (int) $j51_moduleid . ',
    .layerslideshow' . (int) $j51_moduleid . ' .img-fill {
        max-height: ' . $j51_max_height . 'px;
    }
    .layerslideshow' . (int) $j51_moduleid . ' .info-wrapper,
    .layerslideshow .NextArrow,
    .layerslideshow .PrevArrow {
        background-color: ' . $j51_text_bg_color . ';
    }
    .layerslideshow' . (int) $j51_moduleid . ' .active .layerslideshow-title,
    .layerslideshow' . (int) $j51_moduleid . ' .active .layerslideshow-caption {
        -webkit-animation-duration: ' . $j51_anim_speed . 'ms;
        animation-duration: ' . $j51_anim_speed . 'ms;
    }
    .layerslideshow' . (int) $j51_moduleid . ' .active .layerslideshow-title {
        -webkit-animation-delay: ' . $j51_title_delay . 'ms;
        animation-delay: ' . $j51_title_delay . 'ms;
    }
    .layerslideshow' . (int) $j51_moduleid . ' .active .layerslideshow-caption {
        -webkit-animation-delay: ' . $j51_caption_delay . 'ms;
        animation-delay: ' . $j51_caption_delay . 'ms;
    }
    @media only screen and (max-width: ' . $j51_title_breakpoint . 'px) {
        .layerslideshow' . (int) $j51_moduleid . ' .layerslideshow-title {display: none;}
    }
    @media only screen and (max-width: ' . $j51_caption_breakpoint . 'px) {
        .layerslideshow' . (int) $j51_moduleid . ' .layerslideshow-caption {display: none;}
    }
    @media only screen and (max-width: ' . min($j51_title_breakpoint, $j51_caption_breakpoint) . 'px) {
        .layerslideshow' . (int) $j51_moduleid . ' .info-wrapper {display: none;}
    }
', ['name' => 'mod_j51layerslideshow.theme.' . (int) $j51_moduleid]);

if ($j51_overflow_hidden) {
    $wa->addInlineStyle('
        .layerslideshow' . (int) $j51_moduleid . ' .layerslideshow-title-container,
        .layerslideshow' . (int) $j51_moduleid . ' .layerslideshow-caption-container {
            overflow: hidden;
        }
    ', ['name' => 'mod_j51layerslideshow.overflow.' . (int) $j51_moduleid]);
}

echo '<div class="layerslideshow layerslideshow' . (int) $j51_moduleid . '">';
echo '<div id="layerslideshow' . (int) $j51_moduleid . '">';

if (!empty($j51slideimages)) {
    foreach ($j51slideimages as $item) {
        $slidetype = (strpos($item->j51_slidelink, 'vimeo.com') !== false || strpos($item->j51_slidelink, 'youtube.com') !== false) ? 'item-video' : 'item';
        $alignment = htmlspecialchars((string) $item->j51_slidetextalign, ENT_QUOTES, 'UTF-8');
        $slideImage = htmlspecialchars((string) $item->j51_slideimage, ENT_QUOTES, 'UTF-8');
        $slideTitle = htmlspecialchars((string) $item->j51_slidetitle, ENT_QUOTES, 'UTF-8');
        $slideLink = htmlspecialchars((string) $item->j51_slidelink, ENT_QUOTES, 'UTF-8');

        echo '<div class="' . $slidetype . ' item-align-' . $alignment . '">';
        echo '<div class="img-fill">';
        echo '<img src="' . $slideImage . '" alt="' . $slideTitle . '">';

        if (!empty($item->j51_slidetitle) || !empty($item->j51_slidecaption)) {
            echo '<div class="layerslideshow' . (int) $j51_moduleid . '__info info wrapper960">';
            echo '<div class="info-wrapper" style="max-width: ' . (int) $item->j51_slidetextwidth . 'px;">';

            if (!empty($item->j51_slidetitle)) {
                echo '<div class="layerslideshow-title-container">';
                echo '<' . $j51_title_tag . ' class="layerslideshow-title ';
                echo $item->j51_override_anim ? $item->j51_title_anim : $j51_title_anim_default;
                echo '">';
                echo $item->j51_slidetitle;
                echo '</' . $j51_title_tag . '>';
                echo '</div>';
            }

            if (!empty($item->j51_slidecaption)) {
                echo '<div class="layerslideshow-caption-container">';
                echo '<' . $j51_text_tag . ' class="layerslideshow-caption ';
                echo $item->j51_override_anim ? $item->j51_caption_anim : $j51_caption_anim_default;
                echo '">';
                echo $item->j51_slidecaption;
                echo '</' . $j51_text_tag . '>';
                echo '</div>';
            }

            echo '</div>';
            echo '</div>';
        }

        if (strpos($item->j51_slidelink, 'vimeo.com') !== false || strpos($item->j51_slidelink, 'youtube.com') !== false) {
            echo '<a class="owl-video" href="' . $slideLink . '"></a>';
        }

        if (!empty($item->j51_slidelink)) {
            echo '<a href="' . $slideLink . '" class="slidelink" aria-label="' . $slideTitle . '"';

            if ($item->j51_linknewtab) {
                echo ' target="_blank" rel="noopener noreferrer"';
            }

            echo '></a>';
        }

        echo '</div>';
        echo '</div>';
    }
}

echo '</div>';
echo '<div id="layerslideshow' . (int) $j51_moduleid . '-controls" class="layerslideshow-controls">';
echo '<a role="presentation" id="layerslideshow-prev-' . (int) $j51_moduleid . '" class="layerslideshow-prev" aria-label="' . Text::_('JPREV') . '"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M34.52 239.03L228.87 44.69c9.37-9.37 24.57-9.37 33.94 0l22.67 22.67c9.36 9.36 9.37 24.52.04 33.9L131.49 256l154.02 154.75c9.34 9.38 9.32 24.54-.04 33.9l-22.67 22.67c-9.37 9.37-24.57 9.37-33.94 0L34.52 272.97c-9.37-9.37-9.37-24.57 0-33.94z"></path></svg></a>';
echo '<a role="presentation" id="layerslideshow-next-' . (int) $j51_moduleid . '" class="layerslideshow-next" aria-label="' . Text::_('JNEXT') . '"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"></path></svg></a>';
echo '<div id="layerslideshow' . (int) $j51_moduleid . '-play" style="display:none;"></div>';
echo '<div class="j51-nav-dots" id="layerslideshow' . (int) $j51_moduleid . '-nav">';

if (!empty($j51slideimages)) {
    foreach ($j51slideimages as $item) {
        echo '<span role="button" class="j51-nav-dot"><span></span></span>';
    }
}

echo '</div>';
echo '</div>';
echo '</div>';
