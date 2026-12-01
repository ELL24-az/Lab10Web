<?php
class Form
{
    private $fields = [];
    private $values = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attr: ["required" => true, "default" => "nilai"]
     */
    public function addField($name, $label, $type = "text", $options = [], $attr = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label, "type" => $type,
            "options" => $options, "attr" => $attr
        ];
    }

    // Isi nilai (mis. dari $_POST atau data database) agar input tidak hilang
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function getValue($field)
    {
        $name = $field["name"];
        if (array_key_exists($name, $this->values)) return $this->values[$name];
        return $field["attr"]["default"] ?? ($field["type"] === "checkbox" ? [] : "");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';
        foreach ($this->fields as $field) {
            $name  = $this->e($field["name"]);
            $value = $this->getValue($field);
            $req   = !empty($field["attr"]["required"]) ? ' required' : '';

            echo '<tr><td><label>' . $this->e($field["label"]) . '</label></td><td>';
            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"' . $req . '>'
                        . $this->e($value) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '"' . $req . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name . '" value="'
                            . $this->e($v) . '"' . $chk . $req . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $selected = is_array($value) ? $value : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, array_map('strval', $selected), true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name . '[]" value="'
                            . $this->e($v) . '"' . $chk . '> ' . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '"' . $req . '>';
                    break;
                case "date":
                    echo '<input type="date" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e($value) . '"' . $req . '>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
