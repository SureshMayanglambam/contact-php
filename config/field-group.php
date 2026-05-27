<?php
/**
 * Field Group Configuration
 * Define all form fields here to make the form reusable across projects
 * 
 * Field structure:
 * - name: field name (also used as key)
 * - type: text, tel, email, zip, select, radio, textarea
 * - label: display label
 * - required: true/false
 * - require_if: conditionally required when another field matches a value
 *      single:   ['field' => 'inquiry_type', 'value' => 'ラジオ1']
 *      multiple: ['field' => 'inquiry_type', 'value' => ['ラジオ1', 'ラジオ2']]
 *      list:     [['field' => 'inquiry_type', 'value' => 'ラジオ1'], ['field' => 'checkbox_type', 'value' => 'チェック2']]
 * - placeholder: placeholder text
 * - options: array for select/radio types (key => label)
 * - validation: additional validation rules (optional)
 */

return [
    'inquiry_type' => [
        'name' => 'inquiry_type',
        'type' => 'radio',
        'label' => 'ラジオ',
        'class' => 'radio',
        'required' => true,
        'options' => [
            'ラジオ1',
            'ラジオ2',
            'ラジオ3',
            'ラジオ4',
            'ラジオ5',
            'ラジオ6'
        ]
    ],
    'checkbox_type' => [
        'name' => 'checkbox_type',
        'type' => 'checkbox',
        'label' => 'チェックボックス',
        'class' => 'checkbox',
        'required' => true,
        'options' => [
            'チェック1',
            'チェック2',
            'チェック3',
            'チェック4',
            'チェック5',
            'チェック6'
        ]
    ],
    'name' => [
        'name' => 'name',
        'type' => 'text',
        'label' => 'お名前',
        'class' => 'input-text',
        'required' => true,
        'placeholder' => '山田 太郎'
    ],
    'furigana' => [
        'name' => 'furigana',
        'type' => 'text',
        'label' => 'フリガナ',
        'class' => 'input-text',
        'required' => true,
        'placeholder' => 'ヤマダ タロウ'
    ],
    'tel' => [
        'name' => 'tel',
        'type' => 'tel',
        'label' => '電話番号',
        'class' => 'input-text',
        'required' => true,
        'placeholder' => '000-000-0000'
    ],
    'email' => [
        'name' => 'email',
        'type' => 'email',
        'label' => 'メールアドレス',
        'class' => 'input-text',
        'required' => true,
        'placeholder' => 'info@jtb.co.jp'
    ],
    'zip' => [
        'name' => 'zip',
        'type' => 'zip',
        'label' => '郵便番号',
        'class' => 'input-text small',
        'required' => false,
        'placeholder' => '000-0000'
    ],
    'prefecture' => [
        'name' => 'prefecture',
        'type' => 'select',
        'label' => '都道府県',
        'class' => 'select',
        'required' => false,
        'options' => [
            '北海道', '青森県', '岩手県', '宮城県', '秋田県', '山形県', '福島県',
            '茨城県', '栃木県', '群馬県', '埼玉県', '千葉県', '東京都', '神奈川県',
            '新潟県', '富山県', '石川県', '福井県', '山梨県', '長野県', '岐阜県',
            '静岡県', '愛知県', '三重県', '滋賀県', '京都府', '大阪府', '兵庫県',
            '奈良県', '和歌山県', '鳥取県', '島根県', '岡山県', '広島県', '山口県',
            '徳島県', '香川県', '愛媛県', '高知県', '福岡県', '佐賀県', '長崎県',
            '熊本県', '大分県', '宮崎県', '鹿児島県', '沖縄県'
        ]
    ],
    'address' => [
        'name' => 'address',
        'type' => 'text',
        'label' => '住所',
        'class' => 'input-text',
        'required' => false,
        'require_if' => ['field' => 'inquiry_type', 'value' => 'ラジオ5'],
        'placeholder' => '港区港南一丁目6番31号 品川東急ビル7階'
    ],
    'message' => [
        'name' => 'message',
        'type' => 'textarea',
        'label' => 'お問い合わせ内容',
        'class' => 'text-area',
        'required' => false,
        'placeholder' => 
        '例：資料を上記住所に送ってください。
        サービスの提案希望です。等'
    ],
    'privacy' => [
        'name' => 'privacy',
        'type' => 'checkbox',
        'label' => 'プライバシーポリシー',
        'required' => true,
        'options' => [
            '同意する'
        ]
    ]
];

