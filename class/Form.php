<?php
class Form
{
    private $fields = [];
    private $hidden = [];
    private $action;
    private $submit;
    private $hasFile = false;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addHidden($name, $value)
    {
        $this->hidden[] = ["name" => $name, "value" => $value];
    }

    public function addField($name, $label, $type = "text", $options = [], $extra = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "file"];
        if (!in_array($type, $allowed, true)) $type = "text";
        if ($type === "file") $this->hasFile = true;
        $this->fields[] = [
            "name"     => $name,
            "label"    => $label,
            "type"     => $type,
            "options"  => $options,
            "required" => !empty($extra["required"]),
            "default"  => $extra["default"] ?? null,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function isDefault($value, $default)
    {
        if ($default === null) return false;
        $daftar = array_map('strval', (array)$default);
        return in_array((string)$value, $daftar, true);
    }

    public function displayForm()
    {
        $enctype = $this->hasFile ? ' enctype="multipart/form-data"' : '';
        echo '<form action="' . $this->e($this->action) . '" method="POST"' . $enctype . '>';
        foreach ($this->hidden as $h) {
            echo '<input type="hidden" name="' . $this->e($h["name"])
                . '" value="' . $this->e($h["value"]) . '">';
        }
        echo '<table>';
        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);
            $req  = $field["required"] ? ' required' : '';
            $def  = $field["default"];

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($def) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = $this->isDefault($v, $def) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = $this->isDefault($v, $def) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $chk . $req . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        $chk = $this->isDefault($v, $def) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($def) . '"' . $req . '>';
                    break;

                case "file":
                    echo '<input type="file" name="' . $name . '" accept="image/*"' . $req . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($def) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>