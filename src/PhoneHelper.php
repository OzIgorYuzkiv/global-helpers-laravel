<?php

namespace GlobalHelpers;


class PhoneHelper
{
    /**
     * Приводим номер телефона к формату +38... или +79...
     * если номер не подходит под стандарт, возвращаем null
     *
     * @param $phone
     * @return null|string
     */
    public static function format($phone)
    {

        //Очищаем строку от пробелов и знаков -,)(
        $number = self::clearSymbols($phone);

        $begin = mb_substr($number, 0, 2);

        switch ($begin) {
            //------------------ Украина ---------------------------

            case '30' :
                return mb_strlen($number) == 11
                    ? self::format(mb_substr($number, 1))
                    : null;

            case '37' :
                return mb_strlen($number) == 12
                    ? self::format(mb_substr($number, 1))
                    : null;

            case '38' :
                return mb_strlen($number) == 12
                    ? self::format(mb_substr($number, 2))
                    : (mb_strlen($number) == 13
                        ? self::format(mb_substr($number, 3))
                        : null);

            case '80' :
                return mb_strlen($number) == 11
                    ? self::format(mb_substr($number, 1))
                    : null;

            case '00' :
                return mb_strlen($number) == 11
                    ? self::format(mb_substr($number, 1))
                    : null;

            case '05' :
                return mb_strlen($number) == 10 ? '+38' . $number : null;

            case '06' :
                return mb_strlen($number) == 10 ? '+38' . $number : null;

            case '07' :
                return mb_strlen($number) == 10
                    ? self::format(mb_substr($number, 1))
                    : null;

            case '09' :
                return mb_strlen($number) == 10 ? '+38' . $number : null;

            case '50' :
                return mb_strlen($number) == 9 ? '+380' . $number : null;

            case '63' :
                return mb_strlen($number) == 9 ? '+380' . $number : null;

            case '66' :
                return mb_strlen($number) == 9 ? '+380' . $number : null;

            case '67' :
                return mb_strlen($number) == 9 ? '+380' . $number : null;

            case '68' :
                return mb_strlen($number) == 9 ? '+380' . $number : null;

            case '73' :
                return mb_strlen($number) == 9 ? '+380' . $number : null;

            case '70' :
                return mb_strlen($number) == 11
                    ? self::format(mb_substr($number, 1))
                    : null;

            //------------------ Украина|Россия -------------------------

            case '91' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '92' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '93' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '94' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '95' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '96' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '97' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '98' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);

            case '99' :
                return mb_strlen($number) == 9
                    ? '+380' . $number
                    : (mb_strlen($number) == 10
                        ? '+7' . $number
                        : null);
            //------------------ Россия --------------------------

            case '75' :
                return mb_strlen($number) == 11 ? '+7' . $number : null;

            case '79' :
                return mb_strlen($number) == 11 ? '+' . $number : null;

            case '89' :
                return mb_strlen($number) == 11
                    ? self::format(mb_substr($number, 1))
                    : null;

            case '90' :
                return mb_strlen($number) == 10 ? '+7' . $number : null;
        }

    }


    public static function clearSymbols($phone)
    {
        if (is_null($phone)) {
            return $phone;
        }

        $clearPhone = preg_replace('!\s+|-|\(|\)!', '', $phone);

        preg_match('!\d+!', $clearPhone, $match);

        if (empty($match) || mb_strlen(head($match)) < 9) {
            return null;
        }

        return head($match);
    }

}