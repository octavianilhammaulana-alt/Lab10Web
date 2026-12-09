<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $value = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "file"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "value" => $value
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        $enctype = "";
        foreach ($this->fields as $field) {
            if ($field["type"] === "file") $enctype = ' enctype="multipart/form-data"';
        }

        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $value = $field["value"];
            $required = $field["required"] ? " required" : "";
            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $required . '>' . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $required . '>';
                    foreach ($field["options"] as $v => $label) {
                        $selected = ((string)$v === (string)$value) ? ' selected="selected"' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = ((string)$v === (string)$value) ? ' checked="checked"' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $checked . $required . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $checked = (is_array($value) && in_array((string)$v, $value, true)) ? ' checked="checked"' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $required . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($value) . '"' . $required . '>';
                    break;
                case "file":
                    echo '<input type="file" name="' . $name . '">';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($value) . '"' . $required . '>';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit" name="submit" value="1">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>