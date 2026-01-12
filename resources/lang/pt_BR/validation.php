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

    'accepted'             => 'O campo :attribute precisa ser aceito.',
    'active_url'           => 'O campo :attribute não é uma URL válida.',
    'after'                => 'O campo :attribute precisa ser uma data maior que :date.',
    'after_or_equal'       => 'O campo :attribute precisa ser uma data maior ou igual a :date.',
    'alpha'                => 'O campo :attribute deve somente conter letras.',
    'alpha_dash'           => 'O campo :attribute deve somente conter letras, números, e hífens.',
    'alpha_num'            => 'O campo :attribute deve conter somente letras e números.',
    'array'                => 'O campo :attribute precisa ser um array.',
    'before'               => 'O campo :attribute precisa ser uma data menor que :date.',
    'before_or_equal'      => 'O campo :attribute precisa ser uma data menor ou igual a :date.',
    'between'              => [
        'numeric' => 'O campo :attribute precisa estar entre :min e :max.',
        'file'    => 'O campo :attribute precisa ser entre :min e :max kilobytes.',
        'string'  => 'O campo :attribute precisa ser entre :min e :max caracteres.',
        'array'   => 'O campo :attribute precisa ter entre :min e :max itens.',
    ],
    'boolean'              => 'O campo :attribute precisa ser verdadeiro ou falso.',
    'confirmed'            => 'A confirmação do campo :attribute não corresponde.',
    'date'                 => 'O campo :attribute não é uma data válida.',
    'date_format'          => 'O campo :attribute não corresponde ao formato :format.',
    'different'            => 'Os campos :attribute e :other precisam ser diferentes.',
    'digits'               => 'O campo :attribute precisa ter :digits dígitos.',
    'digits_between'       => 'O campo :attribute precisa ter entre :min e :max dígitos.',
    'dimensions'           => 'O campo :attribute possui dimensões inválidas de imagem.',
    'distinct'             => 'O campo :attribute possui valor duplicado.',
    'email'                => 'O campo :attribute precisa ser um endereço de email válido.',
    'exists'               => 'O campo :attribute selecionado é inválido.',
    'file'                 => 'O campo :attribute precisa ser um arquivo.',
    'filled'               => 'O campo :attribute precisa ter um valor.',
    'image'                => 'O campo :attribute precisa ser uma imagem.',
    'in'                   => 'O campo :attribute selecionado é inválido.',
    'in_array'             => 'O campo :attribute não existe em :other.',
    'integer'              => 'O campo :attribute precisa ser um inteiro.',
    'ip'                   => 'O campo :attribute precisa ser um endereço de IP válido.',
    'ipv4'                 => 'O campo :attribute precisa ser um endereço de IPv4 válido.',
    'ipv6'                 => 'O campo :attribute precisa ser um endereço de IPv6 válido.',
    'json'                 => 'O campo :attribute precisa ser uma string JSON válida.',
    'max'                  => [
        'numeric' => 'O campo :attribute não deve ser maior que :max.',
        'file'    => 'O campo :attribute não deve ser maior que :max kilobytes.',
        'string'  => 'O campo :attribute não deve ser maior que :max caracteres.',
        'array'   => 'O campo :attribute não deve conter mais que :max itens.',
    ],
    'mimes'                => 'O campo :attribute precisa ser um arquivo de type: :values.',
    'mimetypes'            => 'O campo :attribute precisa ser um arquivo de type: :values.',
    'min'                  => [
        'numeric' => 'O campo :attribute deve ser pelo menos :min.',
        'file'    => 'O campo :attribute deve ser pelo menos :min kilobytes.',
        'string'  => 'O campo :attribute deve ser pelo menos :min caracteres.',
        'array'   => 'O campo :attribute deve conter pelo menos :min itens.',
    ],
    'not_in'               => 'O campo :attribute é inválido.',
    'numeric'              => 'O campo :attribute precisa ser um número.',
    'present'              => 'O campo :attribute precisa estar presente.',
    'regex'                => 'O formato do campo :attribute é inválido.',
    'required'             => 'O campo :attribute é obrigatório.',
    'required_if'          => 'O campo :attribute é obrigatório quando :other é :value.',
    'required_unless'      => 'O campo :attribute é obrigatório a menos que :other esteja em :values.',
    'required_with'        => 'O campo :attribute é obrigatório quando :values está presente.',
    'required_with_all'    => 'O campo :attribute é obrigatório quando :values está presente.',
    'required_without'     => 'O campo :attribute é obrigatório quando :values não está presente.',
    'required_without_all' => 'O campo :attribute é obrigatório quando nenhum dos :values está presente.',
    'same'                 => 'Os campos :attribute e :other devem corresponder.',
    'size'                 => [
        'numeric' => 'O campo :attribute precisa ter :size.',
        'file'    => 'O campo :attribute precisa ter :size kilobytes.',
        'string'  => 'O campo :attribute precisa ter :size caracteres.',
        'array'   => 'O campo :attribute precisa conter :size itens.',
    ],
    'string'               => 'O campo :attribute precisa ser uma string.',
    'timezone'             => 'O campo :attribute precisa ser uma zona válida.',
    'unique'               => 'O campo :attribute já está em uso.',
    'uploaded'             => 'O campo :attribute não foi carregado.',
    'url'                  => 'O formato do campo :attribute é inválido.',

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
