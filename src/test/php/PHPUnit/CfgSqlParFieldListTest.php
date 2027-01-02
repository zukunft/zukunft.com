<?php

declare(strict_types=1);

namespace Zukunft\ZukunftCom\test\php\PHPUnit;

use PHPUnit\Framework\TestCase;
use Zukunft\ZukunftCom\main\php\cfg\db\sql;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_field_type;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_field_list;
use Zukunft\ZukunftCom\main\php\cfg\db\sql_par_type;
use Zukunft\ZukunftCom\main\php\cfg\user\user;
use Zukunft\ZukunftCom\main\php\cfg\user\user_db;
use Zukunft\ZukunftCom\main\php\cfg\word\word;
use Zukunft\ZukunftCom\main\php\shared\const\fields\fields;
use Zukunft\ZukunftCom\main\php\shared\const\fields\word_fields;
use Zukunft\ZukunftCom\main\php\shared\const\users;
use Zukunft\ZukunftCom\main\php\shared\enum\change_tables;
use Zukunft\ZukunftCom\test\php\const\word_names;

final class CfgSqlParFieldListTest extends TestCase
{

    public function test_set(): void
    {
        $test_name = 'set converts a field type to the parameter type';
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->set([[word_fields::FLD_ID, word_names::MATH_ID, sql_field_type::KEY_INT]]);
        $types = $fvt_lst->types();
        $this->assertSame([sql_par_type::INT], $types, $test_name);

        $test_name = 'set uses a text parameter if the type is given as text';
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->set([[word_fields::FLD_NAME, word_names::MATH, '']]);
        $types = $fvt_lst->types();
        $this->assertSame([sql_par_type::TEXT], $types, $test_name);
    }

    public function test_values(): void
    {
        $test_name = 'values lists the value of each field';
        $fvt_lst = $this->id_and_name();
        $values = $fvt_lst->values();
        $this->assertSame([word_names::MATH_ID, word_names::MATH], $values, $test_name);

        $test_name = 'an empty list has no values';
        $fvt_lst = new sql_par_field_list();
        $values = $fvt_lst->values();
        $this->assertSame([], $values, $test_name);
    }

    public function test_types(): void
    {
        $test_name = 'types lists the parameter type of each field';
        $fvt_lst = $this->id_and_name();
        $types = $fvt_lst->types();
        $this->assertSame([sql_par_type::INT, sql_par_type::TEXT], $types, $test_name);

        $test_name = 'an empty list has no types';
        $fvt_lst = new sql_par_field_list();
        $types = $fvt_lst->types();
        $this->assertSame([], $types, $test_name);
    }

    public function test_db_values(): void
    {
        $test_name = 'the database value of a reference is its id';
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(user_db::FLD_ID, users::SYSTEM_TEST_NAME, null, null, '', users::SYSTEM_TEST_ID);
        $db_values = $fvt_lst->db_values();
        $this->assertSame([users::SYSTEM_TEST_ID], $db_values, $test_name);

        $test_name = 'the database sets the time of now itself, so it is no database value';
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(fields::FLD_LAST_UPDATE, sql::NOW, sql_par_type::TIME);
        $db_values = $fvt_lst->db_values();
        $this->assertSame([], $db_values, $test_name);
    }

    public function test_intersect(): void
    {
        $test_name = 'intersect returns the fields with the given names';
        $fvt_lst = $this->id_and_name();
        $flds = $fvt_lst->intersect([word_fields::FLD_NAME]);
        $names = array_map(fn($fld) => $fld->name, $flds);
        $this->assertSame([word_fields::FLD_NAME], $names, $test_name);

        $test_name = 'intersect with no matching name returns no field';
        $flds = $fvt_lst->intersect([fields::FLD_DESCRIPTION]);
        $this->assertSame([], $flds, $test_name);
    }

    public function test_get_diff(): void
    {
        $test_name = 'get_diff returns the fields without the given names';
        $fvt_lst = $this->id_and_name();
        $dif_lst = $fvt_lst->get_diff([word_fields::FLD_ID]);
        $names = $dif_lst->names();
        $this->assertSame([word_fields::FLD_NAME], $names, $test_name);

        $test_name = 'get_diff without all names returns no field';
        $dif_lst = $fvt_lst->get_diff([word_fields::FLD_ID, word_fields::FLD_NAME]);
        $names = $dif_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    public function test_merge(): void
    {
        $test_name = 'merge adds the fields of the other list';
        $fvt_lst = $this->id_and_name();
        $lst = new sql_par_field_list();
        $lst->add_field(fields::FLD_DESCRIPTION, word_names::MATH);
        $names = $fvt_lst->merge($lst)->names();
        $this->assertSame([word_fields::FLD_ID, word_fields::FLD_NAME, fields::FLD_DESCRIPTION], $names, $test_name);

        $test_name = 'merge does not add a field with a name that is already in the list';
        $fvt_lst = $this->id_and_name();
        $lst = $this->id_and_name();
        $names = $fvt_lst->merge($lst)->names();
        $this->assertSame([word_fields::FLD_ID, word_fields::FLD_NAME], $names, $test_name);
    }

    public function test_add_user(): void
    {
        $test_name = 'add_user adds the new user with the user before as the old value';
        $fvt_lst = new sql_par_field_list();
        $wrd_new = $this->word_of(users::SYSTEM_TEST_PARTNER_ID);
        $wrd_db = $this->word_of(users::SYSTEM_TEST_ID);
        $fvt_lst->add_user($wrd_new, $wrd_db, false, change_tables::WORD_ID);
        $usr_id = $fvt_lst->get_value(user_db::FLD_ID);
        $old_id = $fvt_lst->get_old(user_db::FLD_ID);
        $this->assertSame(users::SYSTEM_TEST_PARTNER_ID, $usr_id, $test_name);
        $this->assertSame(users::SYSTEM_TEST_ID, $old_id, $test_name);

        $test_name = 'add_user adds no field if the user has not changed';
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_user($wrd_db, $wrd_db, false, change_tables::WORD_ID);
        $names = $fvt_lst->names();
        $this->assertSame([], $names, $test_name);
    }

    /**
     * @return sql_par_field_list the id and the name of the word math
     */
    private function id_and_name(): sql_par_field_list
    {
        $fvt_lst = new sql_par_field_list();
        $fvt_lst->add_field(word_fields::FLD_ID, word_names::MATH_ID, sql_par_type::INT);
        $fvt_lst->add_field(word_fields::FLD_NAME, word_names::MATH, sql_par_type::TEXT);
        return $fvt_lst;
    }

    /**
     * @param int $usr_id the id of the user of the word
     * @return word the word math of the given user
     */
    private function word_of(int $usr_id): word
    {
        $usr = new user();
        $usr->set($usr_id);
        $wrd = new word($usr);
        $wrd->set(word_names::MATH_ID, word_names::MATH);
        return $wrd;
    }

}
