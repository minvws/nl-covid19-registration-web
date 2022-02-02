* Variables *
${url_env}              http://localhost:8000
${url_login}            ${url_env}/login
${url_vaccination}      ${url_env}/vaccinations/create
${url_create_user}      ${url_env}/users/create
${url_create_dossier}   ${url_env}/dossier/create


* Keywords *
I login as user: ${user_type}
    Set Test Variable  ${current_user}  ${USER_DICT["${user_type}"]}
    Go To           ${url_login}
    Fill Text       id=email        ${current_user["user_email"]}
    Fill Secret     id=password     $current_user["user_password"]
    Click           id=submitLogin
    Wait Until Network Is Idle
    ${OTP_TOKEN}=   Get OTP         ${current_user["OTP_CODE"]}
    Fill Secret     id=code         $OTP_TOKEN
    Click           id=submitTwoFactor

I am logged in
    Get Text    //html  *=  Ingelogd als: ${current_user["user_name"]}

I change my initial password
    Fill Text   id=current_password         ${USER_DICT["new_user"]["user_password"]}
    Set To Dictionary   ${USER_DICT["new_user"]}
    ...  user_password  password1234!!

    Fill Text   id=password                 ${USER_DICT["new_user"]["user_password"]}
    Fill Text   id=password_confirmation    ${USER_DICT["new_user"]["user_password"]}
    Click       id=submitNewPassword

I see active user: ${is_active}
    IF  ${is_active} == True
        Get Element Count   id=activeUsersTable     expected_value=1    message=Error! No active user(s) found in table.
        Get Element Count   id=inactiveUsersTable   expected_value=0    message=Error! Inactive user(s) found in table.
    ELSE
        Get Element Count   id=activeUsersTable     expected_value=0    message=Error! Active user(s) found in table.
        Get Element Count   id=inactiveUsersTable   expected_value=1    message=Error! No inactive user(s) found in table.
    END

I activate user
    Click    .submitActivateUser

I deactivate user
    Click    .submitDeactivateUser

I see error message: ${ERR_MSG}
    Get Text   xpath=//html  *=  ${ERR_MSG}
