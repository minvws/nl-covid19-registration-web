* Variables *
&{ADMIN_USER}   user_name=Robot Admin
...             user_email=admin@email.com
...             user_password=adminpassword1234!
...             user_roll=admin
&{REG_USER}     user_name=Robot
...             user_email=test@email.com
...             user_password=password1234!
...             user_roll=registrant
&{NEW_USER}     user_name=Test user 3
...             user_email=user3@email.com
...             user_roll=registrant

&{ACC_USER}     user_name=Rein van der Vegt
...             user_email=${NONE}
...             user_password=${NONE}
...             user_roll=admin
...             OTP_CODE=${NONE}


&{USER_DICT}    admin=${ADMIN_USER}  user=${REG_USER}  new_user=${NEW_USER}  brba_acc=${ACC_USER}


* Keywords *
I create a new user: ${user_type}
    [Documentation]  Creating a new user using shell command: ``php artisan``.
    ${USER}             Set Variable    ${USER_DICT["${user_type}"]}
    ${command}          Set Variable    php artisan ${user_type}:create '${USER["user_email"]}' '${USER["user_name"]}' '${USER["user_password"]}'
    Run Process         ${command}      shell=True          alias=create_user
    ${stdout}           ${stderr}       Get Process Result  create_user  stdout=True  stderr=True
    Should Be Empty     ${stderr}       Error creating user: ${USER["user_email"]} in Robot Framework: ${stderr}
    ${OTP_CODE}         Get Regexp Matches  ${stdout}   [A-Z0-9]{16}
    Should Not Be Empty  ${OTP_CODE}       Error creating user: ${USER["user_email"]}, no OTP code found!
    Set To Dictionary   ${USER_DICT["${user_type}"]}  OTP_CODE  ${OTP_CODE[0]}

I add user as admin
    [Documentation]  Creating a new user using admin user in the FE.
    [Arguments]     ${user_email}=user3@email.com
    Set To Dictionary  ${USER_DICT["new_user"]}     user_email      ${user_email}
    Go To       ${base_url}/users/create
    Fill Text   id=email    ${USER_DICT["new_user"]["user_email"]}
    Fill Text   id=name     ${USER_DICT["new_user"]["user_name"]}
    Click       id=submitRegisterUser
    ${tmp_password}     Get Text    css=#temp_pwd p
    Click       id=tempPasswordButton
    Click       id=show-totp-token
    ${token}    Get Text    id=totp-token

    ${token}    Evaluate    $token.split()[1]
    ${OTP}      Get OTP     ${token}
    Fill Text   id=code     ${OTP}
    Click       id=submitActivateAccount
    Set To Dictionary  ${USER_DICT["new_user"]}  user_password  ${tmp_password}
    Set To Dictionary  ${USER_DICT["new_user"]}  OTP_CODE       ${token}
    Take Screenshot         fullPage=True

I see that new user is active
    Get Text    //html                  *=  Gebruiker is toegevoegd en geactiveerd
    ...  message=No confirmation found for registered user!
    Get Text    id=activeUsersTable     *=  ${USER_DICT["new_user"]["user_email"]}
    ...  message=User not found in user table

I see user in db: ${user_email}
    Sleep  2s
    ${registered_user}      Execute Sql String Mapped   select * from users where email\='${user_email}'
    Should Not Be Empty     ${registered_user}  User with email: ${user_email} not found in db!

I set current user: ${user_type}
    ${variables}  Get Variables
    IF  ${variables.get("\@{TEST TAGS}")}
        IF  "E2E" in @{TEST TAGS}
            Set To Dictionary  ${USER_DICT["brba_acc"]}     user_email      %{USERNAME_BRBA}
            Set To Dictionary  ${USER_DICT["brba_acc"]}     user_password   %{PASSWORD_BRBA}
            Set To Dictionary  ${USER_DICT["brba_acc"]}     OTP_CODE        %{OTP_SECRET_BRBA}
        END
    END
    Set Suite Variable  ${current_user}  ${USER_DICT["${user_type}"]}
