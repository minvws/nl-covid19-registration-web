* Variables *
${url_env}          http://localhost:8000
${url_login}        ${url_env}/login
${url_vaccination}  ${url_env}/vaccinations/create
${url_create_user}  ${url_env}/users/create


* Keywords *
I login as user: ${user_type}
    Go To           ${url_login}
    Fill Text       id=email        ${USER_DICT["${user_type}"]["user_email"]}
    Fill Secret     id=password     $USER_DICT["${user_type}"]["user_password"]
    Click           xpath=//form/button
    Wait Until Network Is Idle
    ${OTP_TOKEN}=   Get OTP         ${USER_DICT["${user_type}"]["OTP_CODE"]}
    Fill Secret     id=code         $OTP_TOKEN
    Click           xpath=//form/button

I am logged in as: ${user_type}
    Get Text    //html  *=  Ingelogd als: ${USER_DICT["${user_type}"]["user_name"]}

I change my initial password
    Fill Text   id=current_password         ${USER_DICT["new_user"]["user_password"]}
    Set To Dictionary   ${USER_DICT["new_user"]}
    ...  user_password  password1234!!

    Fill Text   id=password                 ${USER_DICT["new_user"]["user_password"]}
    Fill Text   id=password_confirmation    ${USER_DICT["new_user"]["user_password"]}
    Click       "Opslaan"

I see active user: ${is_active}
    IF  ${is_active} == True
        Get Text   xpath=//table/caption  *=            Actieve gebruikers
        Get Text   xpath=//table/caption  not contains  Inactieve gebruikers
    ELSE
        Get Text   xpath=//table/caption  *=            Inactieve gebruikers
        Get Text   xpath=//table/caption  not contains  Actieve gebruikers
    END
    # Get Text   xpath=//caption[contains(text(), 'Inactieve')] 

I deactivate user
    Click    xpath=//form[contains(@action, "users.toggle-active")]/button

I see error message: ${ERR_MSG}
    Get Text   xpath=//html  *=  ${ERR_MSG}
