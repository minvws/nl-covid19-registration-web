* Keywords *
I login as user: ${user_type}
    I set current user: brba_acc
    Set Suite Variable  ${current_user}  ${USER_DICT["${user_type}"]}
    Sleep  2s
    ${button_present}  Get Element Count    id=logout
    IF  ${button_present} == 1
      Click   id=logout
      Sleep  2s
    END
    Go To           ${base_url}
    Fill Text       id=email        ${current_user["user_email"]}
    Fill Secret     id=password     $current_user["user_password"]
    Click           id=submitLogin
    Wait Until Network Is Idle
    ${OTP_TOKEN}=   Get OTP         ${current_user["OTP_CODE"]}
    Fill Secret     id=code         $OTP_TOKEN
    Click           id=submitTwoFactor

I fail login: ${user_type}
    # I set current user: brba_acc
    # Set Suite Variable  ${current_user}  ${USER_DICT["${user_type}"]}
    Go To           ${base_url}
    Fill Text       id=email        ${current_user["user_email"]}
    Fill Secret     id=password     wrongpassword
    Click           id=submitLogin
    Wait Until Network Is Idle
    Get Text    //html  *=  Deze combinatie van e-mailadres en wachtwoord is niet geldig.

I change password
    Go To      ${base_url}/user/profile
    Fill Secret  id=current_password        $current_user["user_password"]  
    Fill Text  id=password                  newpassword1234   
    Fill Text  id=password_confirmation     newpassword1234
    # debug
    Click      id=submitNewPassword    
    # /users/create

I am logged in
    Get Text    //html  *=  Ingelogd als: ${current_user["user_name"]}

Then I am logged out
    Get Text    //html  *=  Inloggen

I change my initial password
    Fill Text   id=current_password         ${USER_DICT["new_user"]["user_password"]}
    Set To Dictionary   ${USER_DICT["new_user"]}
    ...  user_password  password1234!!

    Fill Text   id=password                 ${USER_DICT["new_user"]["user_password"]}
    Fill Text   id=password_confirmation    ${USER_DICT["new_user"]["user_password"]}
    Click       id=submitNewPassword

I see active user: ${is_active}
    IF  ${is_active} == True
        Get Element Count   id=activeUsersTable     assertion_expected=1    message=Error! No active user(s) found in table.
        Get Element Count   id=inactiveUsersTable   assertion_expected=0    message=Error! Inactive user(s) found in table.
    ELSE
        Get Element Count   id=activeUsersTable     assertion_expected=0    message=Error! Active user(s) found in table.
        Get Element Count   id=inactiveUsersTable   assertion_expected=1    message=Error! No inactive user(s) found in table.
    END

I activate user
    Click    .submitActivateUser

I deactivate user
    Click    .submitDeactivateUser

I see error message: ${ERR_MSG}
    Get Text   xpath=//html  *=  ${ERR_MSG}
