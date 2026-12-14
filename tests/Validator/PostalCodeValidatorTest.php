<?php

namespace Galahad\LaravelAddressing\Tests\Validator;

/**
 * Class PostalCodeValidatorTest.
 *
 * @author Junior Grossi <juniorgro@gmail.com>
 */
class PostalCodeValidatorTest extends BaseValidatorTestCase
{
	public function test_colorado_postal_code()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'US', 'state' => 'CO', 'code' => '80301'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'US', 'state' => 'CO', 'code' => '81000'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
	}

	public function test_array_postal_code_invalid()
	{
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'US', 'state' => 'CO', 'code' => ['80301']],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
	}

	public function test_brazilian_postal_codes()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'BR', 'state' => 'MG', 'code' => '31170-070'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'BR', 'state' => 'MG', 'code' => '31310-190'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
	}

	public function test_colombian_postal_codes_use_department_patterns()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'CO', 'state' => 'ANT', 'code' => '050021'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'CO', 'state' => 'DC', 'code' => '110111'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'CO', 'state' => 'ANT', 'code' => '110111'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
	}

	public function test_pattern_must_match_the_whole_postal_code()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'US', 'state' => 'CO', 'code' => '80301-1234'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'US', 'state' => 'CO', 'code' => '803011'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'BR', 'state' => 'MG', 'code' => 'x31170-070'],
			'rules' => ['code' => 'postal_code:country,state'],
		]));
	}

	public function test_paraguay_postal_codes_have_six_digits()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'PY', 'code' => '001208'],
			'rules' => ['code' => 'postal_code'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'PY', 'code' => '1209'],
			'rules' => ['code' => 'postal_code'],
		]));
	}

	public function test_dutch_postal_codes_reject_unissued_ranges()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'NL', 'code' => '1012 AB'],
			'rules' => ['code' => 'postal_code'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'NL', 'code' => '0123 AB'],
			'rules' => ['code' => 'postal_code'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'NL', 'code' => '1012 SS'],
			'rules' => ['code' => 'postal_code'],
		]));
	}

	public function test_uses_default_field_names()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'US', 'administrative_area' => 'CO', 'code' => '80301'],
			'rules' => ['code' => 'postal_code'],
		]));
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'US', 'state' => 'CO', 'code' => '80301'],
			'rules' => ['code' => 'postal_code'],
		]));
	}

	public function test_uses_country_reg_ex_if_no_admin_area()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'GB', 'administrative_area' => '', 'code' => 'NW4 2HX'],
			'rules' => ['code' => 'postal_code'],
		]));
		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'GB', 'administrative_area' => '', 'code' => '1234567890'],
			'rules' => ['code' => 'postal_code'],
		]));
	}

	public function test_allows_empty_postal_codes_in_countries_where_it_is_optional()
	{
		$this->assertTrue($this->performValidation([
			'data' => ['country' => 'IE', 'administrative_area' => '', 'code' => ''],
			'rules' => ['code' => 'postal_code'],
		]));

		$this->assertFalse($this->performValidation([
			'data' => ['country' => 'IE', 'administrative_area' => '', 'code' => '948723$&(#*'],
			'rules' => ['code' => 'postal_code'],
		]));
	}
}
