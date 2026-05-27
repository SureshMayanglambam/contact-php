<?php
/**
 * Form Builder
 * Generates form HTML based on field-group.php configuration
 */

require_once __DIR__ . '/field-group.php';

/**
 * Get all field configurations
 */
function get_fields() {
    static $fields = null;
    if ($fields === null) {
        $fields = require __DIR__ . '/field-group.php';
    }
    return $fields;
}

/**
 * Get field by name
 */
function get_field($name) {
    $fields = get_fields();
    return isset($fields[$name]) ? $fields[$name] : null;
}

function normalize_require_if($requireIf) {
    if (!is_array($requireIf)) {
        return [];
    }

    $conditions = isset($requireIf['field']) ? [$requireIf] : $requireIf;
    $normalized = [];

    foreach ($conditions as $cond) {
        if (!isset($cond['field'])) {
            continue;
        }
        $expected = isset($cond['value']) ? $cond['value'] : null;
        $normalized[] = [
            'field' => $cond['field'],
            'value' => is_array($expected) ? array_values($expected) : [$expected],
        ];
    }

    return $normalized;
}

function is_field_required($field, $formData = []) {
    if (isset($field['required']) && $field['required']) {
        return true;
    }

    if (isset($field['require_if'])) {
        foreach (normalize_require_if($field['require_if']) as $cond) {
            $depValue = isset($formData[$cond['field']]) ? $formData[$cond['field']] : '';

            if (is_array($depValue)) {
                foreach ($cond['value'] as $ev) {
                    if (in_array($ev, $depValue, true)) {
                        return true;
                    }
                }
            } elseif (in_array($depValue, $cond['value'], true)) {
                return true;
            }
        }
    }

    return false;
}

/**
 * Render a single field by name
 * Use this function in your HTML to manually place form fields
 * 
 * @param string $name Field name (e.g., 'inquiry_type', 'name', 'email')
 * @param array $formData Current form data
 * @return string HTML output
 */
function render_single_field($name, $formData = [], $errors = []) {
    $field = get_field($name);
    if (!$field) {
        return '<!-- Field not found: ' . htmlspecialchars($name) . ' -->';
    }
    return render_field($field, $formData, $errors);
}

/**
 * Render form fields based on configuration
 * 
 * @param array $formData Current form data
 * @return string HTML output
 */
function render_form_fields($formData = []) {
    $fields = get_fields();
    $output = '';
    
    foreach ($fields as $field) {
        $output .= render_field($field, $formData);
    }
    
    return $output;
}

/**
 * Render a single field
 * 
 * @param array $field Field configuration
 * @param array $formData Current form data
 * @return string HTML output
 */
function render_field($field, $formData = [], $errors = []) {
    $output = '';
    $name = $field['name'];
    $type = $field['type'];
    $label = $field['label'];
    $class = isset($field['class']) ? $field['class'] : '';
    $required = is_field_required($field, $formData);
    $value = isset($formData[$name]) ? $formData[$name] : '';
    $options = isset($field['options']) ? $field['options'] : [];
    $placeholder = isset($field['placeholder']) ? $field['placeholder'] : '';
    
    // $output .= '<label for="' . htmlspecialchars($name) . '">';
    // $output .= htmlspecialchars($label);
    // if ($required) {
    //     $output .= ' <span class="required">※</span>';
    // }
    // $output .= '</label>';

    if (isset($field['label']) && trim($field['label']) !== '') {
        $requireIfRules = isset($field['require_if']) ? normalize_require_if($field['require_if']) : [];
        $hasRequireIf = !empty($requireIfRules);
        $requireIfAttr = '';
        if ($hasRequireIf) {
            $rulesJson = json_encode($requireIfRules, JSON_UNESCAPED_UNICODE);
            $requireIfAttr = ' data-require-if="' . htmlspecialchars($rulesJson, ENT_QUOTES) . '"';
        }

        $output .= '<label class="text-label" for="' . htmlspecialchars($name) . '"' . $requireIfAttr . '>';
        $output .= htmlspecialchars($label);
        if ($required || $hasRequireIf) {
            $badgeStyle = $required ? '' : ' style="display:none"';
            $output .= ' <span class="required"' . $badgeStyle . '>必須</span>';
        }
        $output .= '</label>';
    }

    $output .= '<div class="form-group-input">';
    
    switch ($type) {
        case 'radio':
            $output .= '<div class="radio-group">';

            foreach ($options as $optValue => $optLabel) {
                // if array has no keys (numeric array)
                if (is_numeric($optValue)) {
                    $optValue = $optLabel;
                }
                $checked = $value === $optValue ? 'checked' : '';
                $output .= '<label>';
                $output .= '<input class="' . htmlspecialchars($class) . '" type="radio" name="' . htmlspecialchars($name) . '" value="' . htmlspecialchars($optValue) . '" ' . $checked . '>';
                $output .= htmlspecialchars($optLabel);
                $output .= '</label>';
            }
            $output .= '</div>';
        break;
        
        case 'checkbox':

            $output .= '<div class="checkbox-group">';
            foreach ($options as $optValue => $optLabel) {
                if (is_numeric($optValue)) {
                    $optValue = $optLabel;
                }

                $checked = '';
                if (is_array($value) && in_array($optValue, $value)) {
                    $checked = 'checked';
                }

                $output .= '<label>';
                $output .= '<input type="checkbox" name="' . htmlspecialchars($name) . '[]" 
                            value="' . htmlspecialchars($optValue) . '" 
                            class="' . htmlspecialchars($class) . '" ' . $checked . '>';
                $output .= '<span class="check-span">'.htmlspecialchars($optLabel).'</span>';
                $output .= '</label>';
            }
            $output .= '</div>';

        break;
            
        case 'select':

            $output .= '<select class="' . htmlspecialchars($class) . '" id="' . htmlspecialchars($name) . '" name="' . htmlspecialchars($name) . '">';
            $output .= '<option value="">選択してください</option>';
            foreach ($options as $optValue) {
                $selected = $value === $optValue ? 'selected' : '';
                $output .= '<option value="' . htmlspecialchars($optValue) . '" ' . $selected . '>';
                $output .= htmlspecialchars($optValue);
                $output .= '</option>';
            }
            $output .= '</select>';

        break;
            
        case 'textarea':

            $output .= '<textarea class="' . htmlspecialchars($class) . '" 
            id="' . htmlspecialchars($name) . '" 
            name="' . htmlspecialchars($name) . '" 
            placeholder="' . htmlspecialchars($placeholder) . '">';
            $output .= htmlspecialchars($value);
            $output .= '</textarea>';

        break;
            
        case 'zip':

            $output .= '<div class="zip-input">';
            $output .= '<input class="' . htmlspecialchars($class) . '" type="text"
            id="' . htmlspecialchars($name) . '"
            name="' . htmlspecialchars($name) . '"
            value="' . htmlspecialchars($value) . '"
            placeholder="' . htmlspecialchars($placeholder) . '"
            maxlength="8">';
            $output .= '</div>';

        break;
            
        default:

            $inputType = $type;
            $output .= '<input class="' . htmlspecialchars($class) . '" 
            type="' . $inputType . '" 
            id="' . htmlspecialchars($name) . '" 
            name="' . htmlspecialchars($name) . '" 
            value="' . htmlspecialchars($value) . '" 
            placeholder="' . htmlspecialchars($placeholder) . '">';

        break;
    }
    
    if (isset($errors[$name]) && !empty($errors[$name])) {
        $output .= '<div class="field-error">' . htmlspecialchars($errors[$name]) . '</div>';
    }
    
    $output .= '</div>';    
    return $output;
}

/**
 * Render confirmation table rows
 * 
 * @param array $formData Form data to display
 * @return string HTML output
 */
function render_confirm_table($formData) {
    $fields = get_fields();
    $output = '';
    
    foreach ($fields as $field) {
        $name = $field['name'];
        $label = $field['label'];
        $type = $field['type'];
        $options = isset($field['options']) ? $field['options'] : [];
        
        $value = isset($formData[$name]) ? $formData[$name] : '';

        // checkbox (multiple)
        if ($type === 'checkbox' && is_array($value)) {
            $labels = [];
            foreach ($value as $v) {
                $labels[] = isset($options[$v]) ? $options[$v] : $v;
            }
            $value = implode('、', $labels);
        }
        
        // For radio/select, convert value to label
        if (($type === 'radio' || $type === 'select') && isset($options[$value])) {
            $value = $options[$value];
        }
        
        // For textarea, convert newlines to <br>
        if ($type === 'textarea') {
            $value = nl2br(htmlspecialchars($value));
        } else {
            $value = htmlspecialchars($value);
        }
        
        $output .= '<tr>';
        $output .= '<th>' . htmlspecialchars($label) . '</th>';
        $output .= '<td>' . $value . '</td>';
        $output .= '</tr>';
    }
    
    return $output;
}

/**
 * Validate form data based on field configuration
 * 
 * @param array $formData Form data to validate
 * @return array Array of error messages
 */
function validate_form($formData) {
    $fields = get_fields();
    $errors = [];
    
    foreach ($fields as $field) {
        $name = $field['name'];
        $type = $field['type'];
        $label = $field['label'];
        $required = is_field_required($field, $formData);

        // $value = isset($formData[$name]) ? trim($formData[$name]) : '';
        $value = isset($formData[$name]) ? $formData[$name] : '';
        if (!is_array($value)) {
            $value = trim($value);
        }
        
        // Required check
        if ($required && empty($value)) {
            $errors[$name] = $label . 'を入力してください。';
            continue;
        }
        
        // Skip further validation if empty and not required
        if (empty($value)) {
            continue;
        }
        
        // Email validation
        if ($type === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $errors[$name] = '有効なメールアドレスを入力してください。';
        }
    }
    
    return $errors;
}

/**
 * Get labels for radio/select options (for email template)
 * 
 * @param string $fieldName Field name
 * @param string $value Field value
 * @return string Label or original value
 */
// function get_field_label($fieldName, $value) {
//     $field = get_field($fieldName);
//     if (!$field) {
//         return $value;
//     }
    
//     $options = isset($field['options']) ? $field['options'] : [];
    
//     if (isset($options[$value])) {
//         return $options[$value];
//     }
    
//     return $value;
// }

function get_field_label($fieldName, $value) {

    $field = get_field($fieldName);

    if (!$field) {
        return $value;
    }

    $options = isset($field['options']) ? $field['options'] : [];

    // checkbox (array values)
    if (is_array($value)) {

        $labels = [];

        foreach ($value as $v) {
            if (isset($options[$v])) {
                $labels[] = $options[$v];
            } else {
                $labels[] = $v;
            }
        }

        return implode('、', $labels);
    }

    // radio / select
    if (isset($options[$value])) {
        return $options[$value];
    }

    return $value;
}

/**
 * Process form data for email template
 * Converts values to labels for radio/select fields
 * 
 * @param array $formData Raw form data
 * @return array Processed form data
 */
function process_email_data($formData) {
    $fields = get_fields();
    $processed = [];
    
    foreach ($formData as $key => $value) {
        $processed[$key] = get_field_label($key, $value);
    }
    
    return $processed;
}

// ============================================
// Template Parser Functions for .wd files
// ============================================

/**
 * Parse .wd template file and return content
 * 
 * @param string $templateFile Template filename (without extension)
 * @return string Template content
 */
function parse_template($templateFile) {
    $templatePath = __DIR__ . '/../templates/' . $templateFile . '.wd';
    
    if (!file_exists($templatePath)) {
        return '<!-- Template not found: ' . htmlspecialchars($templateFile) . ' -->';
    }
    
    return file_get_contents($templatePath);
}

/**
 * Render errors HTML for template
 * 
 * @param array $errors Array of error messages
 * @return string HTML output
 */
function render_errors($errors) {
    if (empty($errors)) {
        return '';
    }
    
    $output = '<div class="error-list"><ul>';
    foreach ($errors as $error) {
        $output .= '<li>' . htmlspecialchars($error) . '</li>';
    }
    $output .= '</ul></div>';
    
    return $output;
}

/**
 * Render confirm table rows for template
 * 
 * @param array $formData Form data to display
 * @return string HTML output (tr elements)
 */
function render_confirm_fields($formData) {
    $fields = get_fields();
    $output = '';
    
    foreach ($fields as $field) {
        $name = $field['name'];
        $label = $field['label'];
        $type = $field['type'];
        $options = isset($field['options']) ? $field['options'] : [];
        $required = is_field_required($field, $formData);

        $value = isset($formData[$name]) ? $formData[$name] : '';

        // checkbox (multiple)
        if ($type === 'checkbox' && is_array($value)) {
            $labels = [];
            foreach ($value as $v) {
                $labels[] = isset($options[$v]) ? $options[$v] : $v;
            }
            $value = implode('、', $labels);
        }

        // For radio/select, convert value to label
        if (($type === 'radio' || $type === 'select') && isset($options[$value])) {
            $value = $options[$value];
        }
        
        // For textarea, convert newlines to <br>
        if ($type === 'textarea') {
            $value = nl2br(htmlspecialchars($value));
        } else {
            $value = htmlspecialchars($value);
        }
        
        $output .= '<tr>';
        $output .= '<th><span>' . htmlspecialchars($label);
            if ($required) {
                $output .= ' <span class="required">必須</span>';
            }
        $output .= '</span></th>';
        $output .= '<td>' . $value . '</td>';
        $output .= '</tr>';
    }
    
    return $output;
}

/**
 * Process template - replace placeholders with form fields
 * 
 * @param string $templateFile Template filename (without extension)
 * @param array $formData Form data
 * @param array $options Additional options (errors, csrf_token, etc.)
 * @return string Processed HTML
 */
function process_template($templateFile, $formData = [], $options = []) {
    $template = parse_template($templateFile);
    
    // Replace [csrf_token]
    if (isset($options['csrf_token'])) {
        $template = str_replace('[csrf_token]', htmlspecialchars($options['csrf_token']), $template);
    }
    
    // Replace [errors]
    if (isset($options['errors'])) {
        $template = str_replace('[errors]', render_errors($options['errors']), $template);
    } else {
        $template = str_replace('[errors]', '', $template);
    }
    
    // Replace [confirm_fields]
    if (strpos($template, '[confirm_fields]') !== false) {
        $template = str_replace('[confirm_fields]', render_confirm_fields($formData), $template);
    }
    
    // Replace [field_name] placeholders with actual form fields
    $fields = get_fields();
    foreach ($fields as $field) {
        $name = $field['name'];
        $placeholder = '[' . $name . ']';
        
        if (strpos($template, $placeholder) !== false) {
        $template = str_replace($placeholder, render_single_field($name, $formData, $options['errors'] ?? []), $template);
        }
    }
    
    return $template;
}