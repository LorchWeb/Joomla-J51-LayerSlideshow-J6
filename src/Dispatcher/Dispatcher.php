<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_j51layerslideshow
 *
 * @copyright   Copyright (C) 2019 Joomla51
 * @license     GNU General Public License version 2 or later
 */

namespace Joomla\Module\J51LayerSlideshow\Site\Dispatcher;

defined('_JEXEC') or die;

use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;

final class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data   = parent::getLayoutData();
        $module = $data['module'];
        $params = $data['params'];

        $data['j51_moduleid']             = (int) $module->id;
        $data['animateIn']                 = $params->get('animateIn');
        $data['animateOut']                = $params->get('animateOut');
        $data['j51slideimages']            = $params->get('j51slideimages');
        $data['j51_slidetextwidth']        = $params->get('j51_slidetextwidth', '700');
        $data['j51_slidetextalign']        = $params->get('j51_slidetextalign', 'center');
        $data['j51_text_bg_color']         = $params->get('j51_text_bg_color', '');
        $data['j51_title_color']           = $params->get('j51_title_color');
        $data['j51_title_tag']             = $params->get('j51_title_tag', 'h2');
        $data['j51_title_anim_default']    = $params->get('j51_title_anim_default', 'fadeIn');
        $data['j51_text_color']            = $params->get('j51_text_color');
        $data['j51_text_tag']              = $params->get('j51_text_tag', 'p');
        $data['j51_caption_anim_default']  = $params->get('j51_caption_anim_default', 'fadeIn');
        $data['autoplay']                  = (int) $params->get('autoplay', 1);
        $data['autoplaySpeed']             = (int) $params->get('autoplaySpeed', 4000);
        $data['speed']                     = (int) $params->get('speed', 600);
        $data['j51_max_height']            = (int) $params->get('j51_max_height', 600);
        $data['j51_header_overlap']        = (int) $params->get('j51_header_overlap');
        $data['j51_title_breakpoint']      = (int) $params->get('j51_title_breakpoint', 0);
        $data['j51_caption_breakpoint']    = (int) $params->get('j51_caption_breakpoint', 440);
        $data['j51_overflow_hidden']       = (int) $params->get('j51_overflow_hidden', 0);
        $data['j51_anim_speed']            = (int) $params->get('j51_anim_speed', 1500);
        $data['j51_title_delay']           = (int) $params->get('j51_title_delay', 0);
        $data['j51_caption_delay']         = (int) $params->get('j51_caption_delay', 500);

        return $data;
    }
}
