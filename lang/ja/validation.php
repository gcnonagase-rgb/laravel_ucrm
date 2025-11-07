<?php

return [

    /*
    |--------------------------------------------------------------------------
    | バリデーションの言語行
    |--------------------------------------------------------------------------
    |
    | 以下の言語行はバリデータクラスが使用するデフォルトのエラーメッセージです。
    | サイズに関するルールのように複数のバージョンを持つものもあります。
    |
    */

    'accepted'             => ':attributeを承認してください。',
    'accepted_if'          => ':otherが:valueの場合、:attributeを承認してください。',
    'active_url'           => ':attributeは有効なURLではありません。',
    'after'                => ':attributeには:dateより後の日付を指定してください。',
    'after_or_equal'       => ':attributeには:dateと同日かそれ以降の日付を指定してください。',
    'alpha'                => ':attributeは文字のみ指定できます。',
    'alpha_dash'           => ':attributeは英数字、ダッシュ、アンダースコアのみ指定できます。',
    'alpha_num'            => ':attributeは英数字のみ指定できます。',
    'array'                => ':attributeは配列でなければなりません。',
    'ascii'                => ':attributeは1バイトの英数字および記号のみ使用できます。',
    'before'               => ':attributeには:dateより前の日付を指定してください。',
    'before_or_equal'      => ':attributeには:dateと同日かそれ以前の日付を指定してください。',
    'between'              => [
        'array'   => ':attributeには:min〜:max個の項目を含める必要があります。',
        'file'    => ':attributeは:min〜:maxキロバイトでなければなりません。',
        'numeric' => ':attributeは:min〜:maxの間でなければなりません。',
        'string'  => ':attributeは:min〜:max文字でなければなりません。',
    ],
    'boolean'              => ':attributeはtrueかfalseでなければなりません。',
    'confirmed'            => ':attributeの確認が一致しません。',
    'current_password'     => 'パスワードが正しくありません。',
    'date'                 => ':attributeは有効な日付ではありません。',
    'date_equals'          => ':attributeは:dateと同じ日付でなければなりません。',
    'date_format'          => ':attributeの形式は:formatと一致しません。',
    'decimal'              => ':attributeは:decimal桁の小数が必要です。',
    'declined'             => ':attributeは却下されなければなりません。',
    'declined_if'          => ':otherが:valueの場合、:attributeは却下されなければなりません。',
    'different'            => ':attributeと:otherは異なる必要があります。',
    'digits'               => ':attributeは:digits桁でなければなりません。',
    'digits_between'       => ':attributeは:min〜:max桁でなければなりません。',
    'dimensions'           => ':attributeの画像サイズが無効です。',
    'distinct'             => ':attributeに重複した値があります。',
    'doesnt_end_with'      => ':attributeは次のいずれかで終わってはいけません: :values。',
    'doesnt_start_with'    => ':attributeは次のいずれかで始まってはいけません: :values。',
    'email'                => ':attributeは有効なメールアドレスでなければなりません。',
    'ends_with'            => ':attributeは次のいずれかで終わる必要があります: :values。',
    'enum'                 => '選択された:attributeは無効です。',
    'exists'               => '選択された:attributeは無効です。',
    'file'                 => ':attributeはファイルでなければなりません。',
    'filled'               => ':attributeに値を指定してください。',
    'gt'                   => [
        'array'   => ':attributeは:value項目より多くなければなりません。',
        'file'    => ':attributeは:valueキロバイトより大きくなければなりません。',
        'numeric' => ':attributeは:valueより大きくなければなりません。',
        'string'  => ':attributeは:value文字より多くなければなりません。',
    ],
    'gte'                  => [
        'array'   => ':attributeは:value項目以上でなければなりません。',
        'file'    => ':attributeは:valueキロバイト以上でなければなりません。',
        'numeric' => ':attributeは:value以上でなければなりません。',
        'string'  => ':attributeは:value文字以上でなければなりません。',
    ],
    'image'                => ':attributeは画像でなければなりません。',
    'in'                   => '選択された:attributeは無効です。',
    'in_array'             => ':attributeは:otherに存在しません。',
    'integer'              => ':attributeは整数でなければなりません。',
    'ip'                   => ':attributeは有効なIPアドレスでなければなりません。',
    'ipv4'                 => ':attributeは有効なIPv4アドレスでなければなりません。',
    'ipv6'                 => ':attributeは有効なIPv6アドレスでなければなりません。',
    'json'                 => ':attributeは有効なJSON文字列でなければなりません。',
    'lowercase'            => ':attributeは小文字でなければなりません。',
    'lt'                   => [
        'array'   => ':attributeは:value項目より少なくなければなりません。',
        'file'    => ':attributeは:valueキロバイトより小さくなければなりません。',
        'numeric' => ':attributeは:valueより小さくなければなりません。',
        'string'  => ':attributeは:value文字より少なくなければなりません。',
    ],
    'lte'                  => [
        'array'   => ':attributeは:value項目より多くあってはいけません。',
        'file'    => ':attributeは:valueキロバイト以下でなければなりません。',
        'numeric' => ':attributeは:value以下でなければなりません。',
        'string'  => ':attributeは:value文字以下でなければなりません。',
    ],
    'mac_address'          => ':attributeは有効なMACアドレスでなければなりません。',
    'max'                  => [
        'array'   => ':attributeは:max個を超えてはいけません。',
        'file'    => ':attributeは:maxキロバイトを超えてはいけません。',
        'numeric' => ':attributeは:maxを超えてはいけません。',
        'string'  => ':attributeは:max文字を超えてはいけません。',
    ],
    'max_digits'           => ':attributeは:max桁を超えてはいけません。',
    'mimes'                => ':attributeは次のタイプのファイルでなければなりません: :values。',
    'mimetypes'            => ':attributeは次のタイプのファイルでなければなりません: :values。',
    'min'                  => [
        'array'   => ':attributeには少なくとも:min個の項目が必要です。',
        'file'    => ':attributeは少なくとも:minキロバイトでなければなりません。',
        'numeric' => ':attributeは少なくとも:minでなければなりません。',
        'string'  => ':attributeは少なくとも:min文字でなければなりません。',
    ],
    'min_digits'           => ':attributeは少なくとも:min桁でなければなりません。',
    'missing'              => ':attributeフィールドは存在してはいけません。',
    'missing_if'           => ':otherが:valueの場合、:attributeフィールドは存在してはいけません。',
    'missing_unless'       => ':otherが:valueでない限り、:attributeフィールドは存在してはいけません。',
    'missing_with'         => ':valuesが存在する場合、:attributeフィールドは存在してはいけません。',
    'missing_with_all'     => ':valuesが存在する場合、:attributeフィールドは存在してはいけません。',
    'multiple_of'          => ':attributeは:valueの倍数でなければなりません。',
    'not_in'               => '選択された:attributeは無効です。',
    'not_regex'            => ':attributeの形式が無効です。',
    'numeric'              => ':attributeは数値でなければなりません。',
    'password'             => [
        'letters'       => ':attributeには少なくとも1文字の英字を含めてください。',
        'mixed'         => ':attributeには少なくとも1文字の大文字と1文字の小文字を含めてください。',
        'numbers'       => ':attributeには少なくとも1つの数字を含めてください。',
        'symbols'       => ':attributeには少なくとも1つの記号を含めてください。',
        'uncompromised' => '指定された:attributeはデータ流出に含まれている可能性があります。別の:attributeを選択してください。',
    ],
    'present'              => ':attributeフィールドを送信してください。',
    'prohibited'           => ':attributeフィールドは禁止されています。',
    'prohibited_if'        => ':otherが:valueの場合、:attributeフィールドは禁止されています。',
    'prohibited_unless'    => ':otherが:valuesに含まれない限り、:attributeフィールドは禁止されています。',
    'prohibits'            => ':attributeフィールドは:otherの存在を禁止します。',
    'regex'                => ':attributeの形式が無効です。',
    'required'             => ':attributeは必須です。',
    'required_array_keys'  => ':attributeフィールドは次のキーを含める必要があります: :values。',
    'required_if'          => ':otherが:valueの場合、:attributeは必須です。',
    'required_if_accepted' => ':otherが承認されている場合、:attributeは必須です。',
    'required_unless'      => ':otherが:valuesに含まれない限り、:attributeは必須です。',
    'required_with'        => ':valuesが存在する場合、:attributeは必須です。',
    'required_with_all'    => ':valuesが全て存在する場合、:attributeは必須です。',
    'required_without'     => ':valuesが存在しない場合、:attributeは必須です。',
    'required_without_all' => ':valuesのいずれも存在しない場合、:attributeは必須です。',
    'same'                 => ':attributeと:otherは一致する必要があります。',
    'size'                 => [
        'array'   => ':attributeは:size個の項目を含める必要があります。',
        'file'    => ':attributeは:sizeキロバイトでなければなりません。',
        'numeric' => ':attributeは:sizeでなければなりません。',
        'string'  => ':attributeは:size文字でなければなりません。',
    ],
    'starts_with'          => ':attributeは次のいずれかで始まる必要があります: :values。',
    'string'               => ':attributeは文字列でなければなりません。',
    'timezone'             => ':attributeは有効なタイムゾーンでなければなりません。',
    'unique'               => ':attributeは既に存在します。',
    'uploaded'             => ':attributeのアップロードに失敗しました。',
    'uppercase'            => ':attributeは大文字でなければなりません。',
    'url'                  => ':attributeは有効なURLでなければなりません。',
    'ulid'                 => ':attributeは有効なULIDでなければなりません。',
    'uuid'                 => ':attributeは有効なUUIDでなければなりません。',

    /*
    |--------------------------------------------------------------------------
    | カスタムバリデーション言語行
    |--------------------------------------------------------------------------
    |
    | ここでは "attribute.rule" の形式でカスタムメッセージを定義できます。
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | カスタム属性名
    |--------------------------------------------------------------------------
    |
    | 属性プレースホルダ（:attribute）をより読みやすい名前に置き換える場合に使用します。
    |
    */

    'attributes' => [
        'title' => 'タイトル',
        'content' => '内容',
        'name' => 'メニュー',
        'memo' => 'メモ',
        'price' => '価格',
        'kana' => 'カナ',
        'tel' => '電話番号',
        'email' => 'メールアドレス',
        'postcode' => '郵便番号',
        'address' => '住所',
        'birthday' => '誕生日',
        'gender' => '性別',
    ],
];
