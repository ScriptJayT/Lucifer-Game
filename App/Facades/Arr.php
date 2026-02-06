<?php namespace Lucifer\Facades;

class Arr {
    public static function diveGet(array $_arr, array $_keys): mixed {
        if(count($_keys) < 1) return null;
        $currentKey = array_shift($_keys);

        if(!isset($_arr[$currentKey])) return null;
        $currentValue = $_arr[$currentKey];

        //return if we reached the latest key; or if value is not diveable (an array)
        if(
            count($_keys) < 1
            || "array" !== gettype($currentValue)
        ) return $currentValue;
        // else dive deeper
        $nextArr = $currentValue;
        $nextKeys = array_values($_keys);
        return Arr::diveGet(
            $nextArr,
            $nextKeys,
        );
    }
    public static function diveSet(array &$_arr, array $_keys, mixed $_value): bool {
        if(count($_keys) < 1) return false;
        $currentKey = array_shift($_keys);

        if(!isset($_arr[$currentKey])) {
            //we are where we need to be
            if(count($_keys) < 1) {
                $_arr[$currentKey] = $_value;
                return true;
            }
            //else create new lvl to dive deeper in
            else $_arr[$currentKey] = [];
        } else if(count($_keys) < 1) {
            //we are where we need to be
            $_arr[$currentKey] = $_value;
            return true;
        }

        //return if we reached the latest key; or if value is not diveable (an array)
        $currentValue = &$_arr[$currentKey];
        if(
            count($_keys) < 1
            || "array" !== gettype($currentValue)
        ) return false;

        // else dive deeper
        $nextArr = &$currentValue;
        $nextKeys = array_values($_keys);
        return Arr::diveSet(
            $nextArr,
            $nextKeys,
            $_value,
        );
    }
    public static function find(array $_array, callable $_callable ): mixed {
        foreach($_array as $_key => $_e) { if($_callable($_e, $_key)) return $_e; }
        return null;
    }
    public static function takeFrom(int $_amountToReturn, array $_arrayToTakeFrom, bool $_takeFromEnd = false): array {
        $array = $_arrayToTakeFrom;
        if($_takeFromEnd) $array = array_reverse($_arrayToTakeFrom, true);
        if(count($array) <= $_amountToReturn) return $array;
        return array_slice($array, 0, $_amountToReturn, true);
    }
}