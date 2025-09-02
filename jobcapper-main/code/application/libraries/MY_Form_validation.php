<?php class MY_Form_validation extends CI_Form_validation

{

    /**

     * Verify that a string contains a specified number of

     * uppercase, lowercase, and numbers.     *

     * @access public     *

     * @param String $str

     * @param String $format     *

     * @return int

     */

    public function password_check($str, $format)

    {

        $ret = TRUE;



        list($special, $lowercase, $number,$uppercase) = explode(',', $format);



      //  $str_uc = $this->count_uppercase($str);

        $str_lc = $this->count_lowercase($str);

        $str_num = $this->count_numbers($str);

		$str_special = $this->count_special($str);

		/*if ($str_special < $special) // lacking uppercase characters
        {
            $ret = FALSE;
            $this->set_message('password_check', 'Password must contain at least '.$special.' special characters.');

        }
        */

		

        if ($str_lc < $lowercase) // lacking lowercase characters

        {

            $ret = FALSE;

            $this->set_message('password_check', 'Password must contain at least ' . $lowercase . ' lowercase characters.');

        }

        elseif ($str_num < $number) //  lacking numbers

        {

            $ret = FALSE;

            $this->set_message('password_check', 'Password must contain at least ' . $number . ' numbers characters.');

        }



        return $ret;

    }



    /**

     * count the number of times an expression appears in a string

     *

     * @access private

     *

     * @param String $str

     * @param String $exp

     *

     * @return int

     */

    private function count_occurrences($str, $exp)

    {

        $match = array();

        preg_match_all($exp, $str, $match);



        return count($match[0]);

    }



    /**

     * count the number of lowercase characters in a string

     *

     * @access private

     *

     * @param String $str

     *

     * @return int

     */

    private function count_lowercase($str)

    {

        return $this->count_occurrences($str, '/[a-z]/');

    }



    /**

     * count the number of uppercase characters in a string

     *

     * @access private

     *

     * @param String $str

     *

     * @return int

     */

    private function count_uppercase($str)

    {

        return $this->count_occurrences($str, '/[A-Z]/');

    }

	

	 private function count_special($str)

    {

        return $this->count_occurrences($str, '/[^a-zA-Z\d]/');

    }



    /**

     * count the number of numbers characters in a string

     *

     * @access private

     *

     * @param String $str

     *

     * @return int

     */

    private function count_numbers($str)

    {

        return $this->count_occurrences($str, '/[0-9]/');

    }

	

	/**

	 * Match one field to another

	 *

	 * @access	public

	 * @param	string

	 * @param	field

	 * @return	bool

	 */

	public function matches_str_ci($str, $field)

	{

	//The Email field does not match the Email confirmation field.

	$this->set_message('matches_str_ci', "This %s field does not match the %s! field");

		if ( ! isset($_POST[$field]))

		{

			return FALSE;

		}



		$field = $_POST[$field];



		return (strtolower($str) !== strtolower($field)) ? FALSE : TRUE;

	}

} ?>