<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines contain the default error messages used by
    | the validator class. Some of these rules have multiple versions such
    | as the size rules. Feel free to tweak each of these messages here.
    |
    */

    'accepted'             => 'Das :attribute muss gültig sein.',
    'active_url'           => ':attribute ist keine gültige URL.',
    'after'                => ':attribute muss ein Datum nach dem :date sein.',
    'after_or_equal'       => ':attribute muss ein Datum nach oder gleich dem :date sein.',
    'alpha'                => 'Das Feld :attribute darf nur Buchstaben enthalten.',
    'alpha_dash'           => 'Das Feld :attribute darf nur Buchstaben, Zahlen und Bindungsstriche enthalten.',
    'alpha_num'            => 'Das Feld :attribute darf nur Buchstaben und Zahlen enthalten.',
    'array'                => 'Das Feld :attribute muss ein Array sein.',
    'before'               => 'Das Feld :attribute muss ein Datum vor dem :date sein.',
    'before_or_equal'      => 'Das Feld :attribute muss ein Datum vor oder gleich dem :date sein.',
    'between'              => [
        'numeric' => 'Das Feld :attribute muss einen Wert zwischen :min und :max haben.',
        'file'    => 'Die Datei :attribute muss zwischen :min und :max KB groß sein.',
        'string'  => 'Das Feld :attribute darf nur :min bis :max Buchstaben enthalten.',
        'array'   => 'Das Feld :attribute darf nur :min bis :max Einträge enthalten.',
    ],
    'boolean'              => 'Das Feld :attribute muss wahr oder falsch sein.',
    'confirmed'            => 'Das Feld :attribute entspricht nicht des erwarteten Bestätigungscodes.',
    'date'                 => 'Das Feld :attribute ist kein gültiges Datum.',
    'date_format'          => 'Das Feld :attribute muss dem Format :format entsprechen.',
    'different'            => 'Das Feld :attribute sowie :other müssen unterschiedliche Werte enthalten.',
    'digits'               => 'Das Feld :attribute muss :digits Zahlen enthalten.',
    'digits_between'       => 'Das Feld :attribute muss zwischen :min und :max Zahlen enthalten.',
    'dimensions'           => 'Das Feld :attribute hat eine ungültige Bildauflösung.',
    'distinct'             => 'Das Feld :attribute hat mindestens einen doppelten Wert.',
    'email'                => 'Das Feld :attribute muss eine gültige E-Mail Adresse sein.',
    'exists'               => 'Das Feld :attribute ist ungültig.',
    'file'                 => 'Das Feld :attribute muss eine Datei sein.',
    'filled'               => 'Das Feld :attribute muss einen Wert enthalten.',
    'image'                => 'Das Feld :attribute muss ein Bild sein.',
    'in'                   => 'Das Feld :attribute ist ungültig.',
    'in_array'             => 'Das Feld :attribute existiert nicht in :other.',
    'integer'              => 'Das Feld :attribute muss eine Ganzzahl sein.',
    'ip'                   => 'Das Feld :attribute muss eine gültige IP-Adresse sein.',
    'ipv4'                 => 'Das Feld :attribute muss eine gültige IPv4-Addresse sein.',
    'ipv6'                 => 'Das Feld :attribute muss eine gültige IPv6-Addresse sein.',
    'json'                 => 'Das Feld :attribute muss ein gültiger JSON-Text sein.',
    'max'                  => [
        'numeric' => 'Das Feld :attribute darf nicht größer als :max sein.',
        'file'    => 'Die Datei :attribute darf nicht größer als :max KB sein.',
        'string'  => 'Das Feld :attribute darf nicht mehr als :max Buchstaben enthalten.',
        'array'   => 'Das Feld :attribute darf nicht mehr als :max Elemente enthalten.',
    ],
    'mimes'                => 'Die Datei :attribute muss einen der folgenden Dateitypen haben: :values.',
    'mimetypes'            => 'Die Datei :attribute muss einen der folgenden Dateitypen haben: :values.',
    'min'                  => [
        'numeric' => 'Das Feld :attribute muss größer als :min sein.',
        'file'    => 'Die Datei :attribute muss größer als :min KB sein.',
        'string'  => 'Das Feld :attribute muss mindestens :min Buchstaben enthalten.',
        'array'   => 'Das Feld :attribute muss mindestens :min Elemente enthalten.',
    ],
    'not_in'               => 'Das markierte Feld :attribute ist ungültig.',
    'numeric'              => 'Das Feld :attribute muss eine Zahl sein.',
    'present'              => 'Das Feld :attribute muss existieren.',
    'regex'                => 'Das Feld :attribute hat ein ungültiges Format.',
    'required'             => 'Das Feld :attribute muss ausgefüllt werden.',
    'required_if'          => 'Das Feld :attribute muss ausgefüllt werden wenn :other den Wert :value enthält.',
    'required_unless'      => 'Das Feld :attribute muss ausgefüllt werden, außer :other ist in :values enthalten.',
    'required_with'        => 'Das Feld :attribute muss ausgefüllt werden wenn :values existiert.',
    'required_with_all'    => 'Das Feld :attribute muss ausgefüllt werden wenn :values existieren.',
    'required_without'     => 'Das Feld :attribute muss ausgefüllt werden wenn :values nicht existieren.',
    'required_without_all' => 'Das Feld :attribute muss ausgefüllt werden wenn keine der Werte :values existieren.',
    'same'                 => 'Das Feld :attribute und :other müssen gleich sein.',
    'size'                 => [
        'numeric' => 'Das Feld :attribute muss exakt :size Zahlen enthalten.',
        'file'    => 'Die Datei :attribute muss exakt :size KB groß sein.',
        'string'  => 'Das Feld :attribute muss exakt :size Buchstaben enthalten.',
        'array'   => 'Das Feld :attribute muss exakt :size Elemente enthalten.',
    ],
    'string'               => 'Das Feld :attribute muss ein Text sein.',
    'timezone'             => 'Das Feld :attribute muss eine gültige Zeitzone sein.',
    'unique'               => 'Das Feld :attribute ist bereits vergeben.',
    'uploaded'             => 'Die Datei :attribute konnte nicht hochgeladen werden.',
    'url'                  => 'Das Feld :attribute hat ein ungültiges Format.',

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Language Lines
    |--------------------------------------------------------------------------
    |
    | Here you may specify custom validation messages for attributes using the
    | convention "attribute.rule" to name the lines. This makes it quick to
    | specify a specific custom language line for a given attribute rule.
    |
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Custom Validation Attributes
    |--------------------------------------------------------------------------
    |
    | The following language lines are used to swap attribute place-holders
    | with something more reader friendly such as E-Mail Address instead
    | of "email". This simply helps us make messages a little cleaner.
    |
    */

    'attributes' => [],

];
