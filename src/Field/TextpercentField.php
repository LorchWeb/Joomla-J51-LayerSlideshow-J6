<?php

namespace Joomla\Module\J51LayerSlideshow\Site\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Form\FormField;

final class TextpercentField extends FormField
{
    protected $type = 'textpercent';

    protected function getInput(): string
    {
        return '<div class="input-group">'
            . '<input class="form-control" type="text" name="' . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8')
            . '" id="' . htmlspecialchars($this->id, ENT_QUOTES, 'UTF-8') . '" value="'
            . htmlspecialchars((string) $this->value, ENT_QUOTES, 'UTF-8') . '">'
            . '<span class="input-group-text">%</span>'
            . '</div>';
    }
}
