<?php
/**
 * Class Form - membangun form HTML secara dinamis (Modul bagian 4.1).
 * Tipe field: text, textarea, select, radio, checkbox, password.
 *
 * Tambahan dari modul: setValues() untuk mengisi nilai field (dipakai form ubah
 * dan untuk menampilkan kembali input saat validasi gagal).
 */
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

    public function addField($name, $label, $type = "text", $options = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password"];
        if (!in_array($type, $allowed, true)) $type = "text";

        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options
        ];
    }

    /**
     * Mengisi nilai field. Format: ["nama_field" => "nilai"].
     * Untuk checkbox, nilainya berupa array. Field password tidak pernah diisi ulang.
     */
    public function setValues(array $values)
    {
        $this->values = $values;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $rawName = $field["name"];
            $name    = $this->e($rawName);
            $current = $this->values[$rawName] ?? null;

            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4">'
                        . $this->e(is_array($current) ? "" : $current) . '</textarea>';
                    break;
                case "select":
                    echo '<select name="' . $name . '">';
                    foreach ($field["options"] as $v => $label) {
                        $selected = (!is_array($current) && $current !== null
                            && (string)$current === (string)$v) ? ' selected' : '';
                        echo '<option value="' . $this->e($v) . '"' . $selected . '>'
                            . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;
                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $checked = (!is_array($current) && $current !== null
                            && (string)$current === (string)$v) ? ' checked' : '';
                        echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "checkbox":
                    $selectedValues = is_array($current) ? array_map('strval', $current) : [];
                    foreach ($field["options"] as $v => $label) {
                        $checked = in_array((string)$v, $selectedValues, true) ? ' checked' : '';
                        echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"' . $checked . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;
                case "password":
                    echo '<input type="password" name="' . $name . '">';
                    break;
                default:
                    echo '<input type="text" name="' . $name . '" value="'
                        . $this->e(is_array($current) ? "" : $current) . '">';
            }
            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}
?>
