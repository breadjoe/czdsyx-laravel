<?php

/**
 * 车型图库配置 — 常州道声音响改装常见车型
 *
 * 结构: brand_key => [label, models => [model_key => display_name, ...]]
 * 图片存储: /uploads/car-library/{brand_key}/{model_key}.jpg
 */
return [
    // ── 日系 ──
    'toyota' => [
        'label' => '丰田',
        'models' => [
            'camry'      => '凯美瑞',
            'corolla'    => '卡罗拉',
            'rav4'       => 'RAV4 荣放',
            'highlander' => '汉兰达',
            'crown'      => '皇冠',
            'avalon'     => '亚洲龙',
            'prado'      => '普拉多',
            'land-cruiser' => '兰德酷路泽',
            'sienna'     => '赛那',
            'granvia'    => '格瑞维亚',
            'bz4x'       => 'bZ4X',
            'vios'       => '威驰',
            'levin'      => '雷凌',
            'frontlander' => '锋兰达',
        ],
    ],
    'lexus' => [
        'label' => '雷克萨斯',
        'models' => [
            'es'  => 'ES',
            'rx'  => 'RX',
            'nx'  => 'NX',
            'ls'  => 'LS',
            'lx'  => 'LX',
            'ux'  => 'UX',
            'is'  => 'IS',
        ],
    ],
    'honda' => [
        'label' => '本田',
        'models' => [
            'civic'      => '思域',
            'accord'     => '雅阁',
            'crv'        => 'CR-V',
            'breeze'     => '皓影',
            'odyssey'    => '奥德赛',
            'fit'        => '飞度',
            'inspire'    => '英仕派',
            'hr-v'       => 'HR-V',
            'elysion'    => '艾力绅',
            'integra'    => '型格',
            'enp1'       => 'e:NP1 极湃1',
        ],
    ],
    'nissan' => [
        'label' => '日产',
        'models' => [
            'xtrail'     => '奇骏',
            'sylphy'     => '轩逸',
            'teana'      => '天籁',
            'qashqai'    => '逍客',
            'patrol'     => '途乐',
            'murano'     => '楼兰',
            'kicks'      => '劲客',
            'ariya'      => 'ARIYA 艾睿雅',
        ],
    ],
    'mazda' => [
        'label' => '马自达',
        'models' => [
            'mazda3'     => '昂克赛拉',
            'cx5'        => 'CX-5',
            'cx50'       => 'CX-50',
            'mazda6'     => '阿特兹',
        ],
    ],
    'subaru' => [
        'label' => '斯巴鲁',
        'models' => [
            'forester'   => '森林人',
            'outback'    => '傲虎',
            'xv'         => 'XV',
            'brz'        => 'BRZ',
        ],
    ],
    'mitsubishi' => [
        'label' => '三菱',
        'models' => [
            'outlander'  => '欧蓝德',
            'pajero'     => '帕杰罗',
        ],
    ],

    // ── 德系 ──
    'bmw' => [
        'label' => '宝马',
        'models' => [
            '3-series'   => '3系',
            '5-series'   => '5系',
            '7-series'   => '7系',
            'x1'         => 'X1',
            'x3'         => 'X3',
            'x5'         => 'X5',
            'x7'         => 'X7',
            'ix'         => 'iX',
            'i3'         => 'i3',
            'ix3'        => 'iX3',
            '4-series'   => '4系',
        ],
    ],
    'mercedes' => [
        'label' => '奔驰',
        'models' => [
            'c-class'    => 'C级',
            'e-class'    => 'E级',
            's-class'    => 'S级',
            'glc'        => 'GLC',
            'gle'        => 'GLE',
            'gls'        => 'GLS',
            'a-class'    => 'A级',
            'glb'        => 'GLB',
            'eqc'        => 'EQC',
            'eqs'        => 'EQS',
            'g-class'    => 'G级',
        ],
    ],
    'audi' => [
        'label' => '奥迪',
        'models' => [
            'a3'         => 'A3',
            'a4l'        => 'A4L',
            'a6l'        => 'A6L',
            'a8l'        => 'A8L',
            'q3'         => 'Q3',
            'q5l'        => 'Q5L',
            'q7'         => 'Q7',
            'etron'      => 'e-tron',
            'a5'         => 'A5',
        ],
    ],
    'volkswagen' => [
        'label' => '大众',
        'models' => [
            'magotan'    => '迈腾',
            'passat'     => '帕萨特',
            'tiguan'     => '途观L',
            'lavida'     => '朗逸',
            'bora'       => '宝来',
            'sagitar'    => '速腾',
            'tayron'     => '探岳',
            'teramont'   => '途昂',
            'golf'       => '高尔夫',
            'id4'        => 'ID.4',
            'touareg'    => '途锐',
            'polo'       => 'Polo',
        ],
    ],
    'porsche' => [
        'label' => '保时捷',
        'models' => [
            'cayenne'    => 'Cayenne',
            'macan'      => 'Macan',
            'panamera'   => 'Panamera',
            'taycan'     => 'Taycan',
            '911'        => '911',
        ],
    ],

    // ── 美系 ──
    'buick' => [
        'label' => '别克',
        'models' => [
            'regal'      => '君威',
            'lacrosse'   => '君越',
            'envision'   => '昂科威',
            'enclave'    => '昂科旗',
            'gl8'        => 'GL8',
            'verano'     => '威朗',
            'excelle'    => '英朗',
            'encore'     => '昂科拉',
        ],
    ],
    'chevrolet' => [
        'label' => '雪佛兰',
        'models' => [
            'malibu'     => '迈锐宝',
            'equinox'    => '探界者',
            'blazer'     => '开拓者',
            'monza'      => '科鲁泽',
        ],
    ],
    'ford' => [
        'label' => '福特',
        'models' => [
            'mondeo'     => '蒙迪欧',
            'explorer'   => '探险者',
            'edge'       => '锐界',
            'escape'     => '锐际',
            'focus'      => '福克斯',
            'mustang'    => '野马',
            'maverick'   => '烈马',
        ],
    ],
    'cadillac' => [
        'label' => '凯迪拉克',
        'models' => [
            'ct4'        => 'CT4',
            'ct5'        => 'CT5',
            'ct6'        => 'CT6',
            'xt4'        => 'XT4',
            'xt5'        => 'XT5',
            'xt6'        => 'XT6',
            'lyriq'      => 'LYRIQ 锐歌',
        ],
    ],
    'jeep' => [
        'label' => 'Jeep',
        'models' => [
            'grand-cherokee' => '大切诺基',
            'wrangler'       => '牧马人',
            'compass'        => '指南者',
            'commander'      => '大指挥官',
        ],
    ],
    'lincoln' => [
        'label' => '林肯',
        'models' => [
            'aviator'    => '飞行家',
            'nautilus'   => '航海家',
            'corsair'    => '冒险家',
            'navigator'  => '领航员',
        ],
    ],

    // ── 韩系 ──
    'hyundai' => [
        'label' => '现代',
        'models' => [
            'tucson'     => '途胜',
            'sonata'     => '索纳塔',
            'elantra'    => '伊兰特',
            'palisade'   => '帕里斯帝',
            'ix35'       => 'ix35',
        ],
    ],
    'kia' => [
        'label' => '起亚',
        'models' => [
            'sportage'   => '狮铂拓界',
            'k5'         => 'K5 凯酷',
            'k3'         => 'K3',
            'carnival'   => '嘉华',
            'ev6'        => 'EV6',
        ],
    ],

    // ── 国产 ──
    'byd' => [
        'label' => '比亚迪',
        'models' => [
            'han'        => '汉',
            'tang'       => '唐',
            'song-plus'  => '宋PLUS',
            'qin-plus'   => '秦PLUS',
            'yuan-plus'  => '元PLUS',
            'seal'       => '海豹',
            'dolphin'    => '海豚',
            'destroyer05' => '驱逐舰05',
            'denza-d9'   => '腾势D9',
            'denza-n7'   => '腾势N7',
            'fangchengbao-bao5' => '方程豹豹5',
            'yangwang-u8' => '仰望U8',
        ],
    ],
    'geely' => [
        'label' => '吉利',
        'models' => [
            'xingyue-l'  => '星越L',
            'boyue'      => '博越',
            'emgrand'    => '帝豪',
            'xingrui'    => '星瑞',
            'monjaro'    => '星越L',
            'preface'    => '星瑞',
            'icon'       => 'ICON',
        ],
    ],
    'lynkco' => [
        'label' => '领克',
        'models' => [
            'lynk01'     => '01',
            'lynk03'     => '03',
            'lynk05'     => '05',
            'lynk06'     => '06',
            'lynk09'     => '09',
        ],
    ],
    'zeekr' => [
        'label' => '极氪',
        'models' => [
            'zeekr001'   => '001',
            'zeekr009'   => '009',
            'zeekr007'   => '007',
            'zeekrx'     => 'X',
        ],
    ],
    'haval' => [
        'label' => '哈弗',
        'models' => [
            'h6'         => 'H6',
            'jolion'     => '初恋',
            'dargo'      => '大狗',
            'h9'         => 'H9',
            'xiaolong'   => '枭龙',
        ],
    ],
    'wey' => [
        'label' => '魏牌',
        'models' => [
            'mocha'      => '摩卡',
            'latte'      => '拿铁',
            'lanshan'    => '蓝山',
        ],
    ],
    'tank' => [
        'label' => '坦克',
        'models' => [
            'tank300'    => '300',
            'tank500'    => '500',
            'tank700'    => '700',
        ],
    ],
    'changan' => [
        'label' => '长安',
        'models' => [
            'uni-v'      => 'UNI-V',
            'uni-k'      => 'UNI-K',
            'uni-t'      => 'UNI-T',
            'cs75plus'   => 'CS75 PLUS',
            'cs55plus'   => 'CS55 PLUS',
            'eado'       => '逸动',
            'deepal-s7'  => '深蓝S7',
            'deepal-sl03' => '深蓝SL03',
            'avatr11'    => '阿维塔11',
            'avatr12'    => '阿维塔12',
        ],
    ],
    'gac' => [
        'label' => '广汽传祺',
        'models' => [
            'gs4'        => 'GS4',
            'gs8'        => 'GS8',
            'gm8'        => 'GM8',
            'gs3'        => 'GS3',
            'm8'         => 'M8',
            'e9'         => 'E9',
            'empow'      => '影酷',
        ],
    ],
    'aion' => [
        'label' => '埃安',
        'models' => [
            'aion-s'     => 'AION S',
            'aion-y'     => 'AION Y',
            'aion-v'     => 'AION V',
            'aion-lx'    => 'AION LX',
        ],
    ],
    'nio' => [
        'label' => '蔚来',
        'models' => [
            'es6'        => 'ES6',
            'es8'        => 'ES8',
            'et5'        => 'ET5',
            'et7'        => 'ET7',
            'ec6'        => 'EC6',
            'ec7'        => 'EC7',
        ],
    ],
    'xpeng' => [
        'label' => '小鹏',
        'models' => [
            'p7'         => 'P7',
            'g6'         => 'G6',
            'g9'         => 'G9',
            'p5'         => 'P5',
            'x9'         => 'X9',
        ],
    ],
    'li' => [
        'label' => '理想',
        'models' => [
            'l9'         => 'L9',
            'l8'         => 'L8',
            'l7'         => 'L7',
            'l6'         => 'L6',
            'mega'       => 'MEGA',
        ],
    ],
    'aito' => [
        'label' => '问界',
        'models' => [
            'm5'         => 'M5',
            'm7'         => 'M7',
            'm9'         => 'M9',
        ],
    ],
    'xiaomi' => [
        'label' => '小米',
        'models' => [
            'su7'        => 'SU7',
        ],
    ],
    'chery' => [
        'label' => '奇瑞',
        'models' => [
            'tiggo7'     => '瑞虎7',
            'tiggo8'     => '瑞虎8',
            'arrizo8'    => '艾瑞泽8',
            'exeed-lx'   => '星途揽月',
            'exeed-tx'   => '星途凌云',
        ],
    ],

    // ── 英系 ──
    'landrover' => [
        'label' => '路虎',
        'models' => [
            'range-rover'       => '揽胜',
            'range-rover-sport' => '揽运',
            'defender'          => '卫士',
            'discovery'         => '发现',
            'evoque'            => '极光',
            'discovery-sport'   => '发现运动',
        ],
    ],
    'mini' => [
        'label' => 'MINI',
        'models' => [
            'cooper'     => 'Cooper',
            'countryman' => 'Countryman',
            'clubman'    => 'Clubman',
        ],
    ],

    // ── 瑞典 ──
    'volvo' => [
        'label' => '沃尔沃',
        'models' => [
            's60'        => 'S60',
            's90'        => 'S90',
            'xc40'       => 'XC40',
            'xc60'       => 'XC60',
            'xc90'       => 'XC90',
        ],
    ],

    // ── 意大利 ──
    'maserati' => [
        'label' => '玛莎拉蒂',
        'models' => [
            'ghibli'     => 'Ghibli',
            'levante'    => 'Levante',
            'grecale'    => 'Grecale',
        ],
    ],
];
