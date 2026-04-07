<?php

namespace Nicotec\CrmBundle\Services\Security;

class VoterArchitect
{
    private string $family;
    private string $category;
    private array $votersName = [];
    private array $supportsInstance = [];

    public function getFamily(): string
    {
        return $this->family;
    }

    public function setFamily(string $family): self
    {
        $this->family = $family;

        return $this;
    }

    public function getCategory(): string
    {
        return $this->category;
    }

    public function setCategory(string $category): self
    {
        $this->category = $category;

        return $this;
    }

//    public function __1()
//    {
//        function parseToRoman(int $number)
//        {
//            $lettersRoman = [
//                1000 => 'M',
//                500 => 'D',
//                400 => 'CD',
//                100 => 'C',
//                50 => 'L',
//                40 => 'XL',
//                10 => 'X',
//                5 => 'V',
//                4 => 'IV',
//                1 => 'I',
//            ];
//
//            $result = '';
//
//            do {
//                foreach ($lettersRoman as $valueRoman => $letterRoman) {
//                    $mod = floor($number / $valueRoman);
//
//                    if ($mod > 0) {
//                        $number -= $valueRoman * $mod;
//                        $result .= str_pad('', strlen($mod) * $letterRoman, $letterRoman);
//
//                        break;
//                    }
//                }
//            } while ($number > 0);
//
//            echo $result . "\r";
//        }
//
//        parseToRoman(4); // === "IV"
//        parseToRoman(37); // === "XXXVII"
//        parseToRoman(143); // === "CXLIII"
//        parseToRoman(1234); // === "MCCXXXIV"
//    }
//
//    public function transformToRot13($stringToTransform)
//    {
//        $alpha = array_flip(range('A', 'Z'));
//
//        $toRot13 = function ($stringToTransform) use ($alpha) {
//            $result = '';
//
//            foreach (str_split($stringToTransform) as $sym) {
//                if (preg_match('/[^a-z]/i', $sym)) {
//                    $result .= $sym;
//
//                    continue;
//                }
//
//                $ref = $alpha[$sym] + 13;
//
//                if ($ref > (26 - 1)) {
//                    $ref -= 26;
//                }
//
//                $result .= $alpha[array_search($ref, $alpha)];
//            }
//
//            echo $result;
//        };
//
//        $toRot13('URYYB JBEYQ'); // HELLO WORLD
//    }
}
