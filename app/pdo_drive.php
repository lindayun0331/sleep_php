<?
/**
 * This file is part of Duang framework.
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the MIT-LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @author    Lulu<moralbodhi@gmail.com>
 * @copyright N+ LAB<TIMESCENTER>
 * @link      http://cloud.timescenter.ncn/
 * @license   http://www.opensource.org/licenses/mit-license.php MIT License
 */
use Duang\bootstrap\db\DuangPdo;

function pdo_get($tablename, $columns = array(), $where = array()) {
   
    return DuangPdo::pdo_get($tablename, $columns, $where);
}


function pdo_getall($tablename, $columns = array(), $where = array()) {
    return DuangPdo::pdo_getall($tablename, $columns, $where);
}

function pdo_join($tablename, $join = array(),$columns = array(), $where = array()) {
    return DuangPdo::pdo_join($tablename, $columns, $where);
}

function pdo_insert($tablename, $data = array()) {
    return DuangPdo::pdo_insert($tablename, $data);
}

function pdo_update($tablename, $data = array(), $where = array()) {
    return DuangPdo::pdo_update($tablename, $data, $where);
}


function pdo_delete($tablename, $where = array()) {
    return DuangPdo::pdo_delete($tablename,$where);
}

function pdo_has($tablename, $where = array()) {
    return DuangPdo::pdo_has($tablename,$where);
}

function pdo_rand($tablename, $columns = array(), $where = array()) {
    return DuangPdo::pdo_rand($tablename, $columns, $where);
}

function pdo_count($tablename, $where = array()) {
    return DuangPdo::pdo_count($tablename, $where);
}


function pdo_max($tablename, $columns = array(), $where = array()) {
    return DuangPdo::pdo_max($tablename, $columns,$where);
}

function pdo_min($tablename, $columns = array(), $where = array()) {
    return DuangPdo::pdo_min($tablename, $columns,$where);
}

function pdo_avg($tablename, $columns = array(), $where = array()) {
    return DuangPdo::pdo_avg($tablename, $columns,$where);
}


function pdo_sum($tablename, $columns = array(), $where = array()) {
    return DuangPdo::pdo_sum($tablename, $columns,$where);
}

function pdo_query($sql) {
	return DuangPdo::pdo_query($sql);
}