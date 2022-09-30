* Settings *
Resource        ../page_objects/general.resource
Force Tags      CI  BRBA-signup
Suite Setup     Setup harrie 7
Suite Teardown  Suite Teardown Steps


* Test Cases *
Add organisation
    Go To    ${base_url}/instelling
    Fill text   id=company  companyName
    Select Options By   id=category  value  Bloedbank
    Fill text   id=commerce_number  66926416
    Fill text   id=zipcode  1054BW
    Fill text   id=house_number  74
    Fill text   id=phone  0612345678
    Fill text   id=signatory_name  ondertekende
    Fill text   id=signatory_email  signatory_email@example.com
    Fill text   id=signatory_phone  0612345678
    Fill text   id=contact-0-name  Contact name
    Fill text   id=contact-0-function  Contact function
    Fill text   id=expected_vaccinations  1
    Click       id=submitForm
    Get Text    //body  *=  Bevestig aanvraag
    Take Screenshot     fullPage=True
    ${ActivationCode}  Get Text  id=organisationActivationCode
    Set Suite Variable    ${ActivationCode}
    I can confirm the form

Organisation form back to form
    Go To    ${base_url}/instelling
    Fill text   id=company  companyName
    Select Options By   id=category  value  Bloedbank
    Fill text   id=commerce_number  66926416
    Fill text   id=zipcode  1054BW
    Fill text   id=house_number  74
    Fill text   id=phone  0612345678
    Fill text   id=signatory_name  ondertekende
    Fill text   id=signatory_email  signatory_email@example.com
    Fill text   id=signatory_phone  0612345678
    Fill text   id=contact-0-name  Contact name
    Fill text   id=contact-0-function  Contact function
    Fill text   id=expected_vaccinations  1
    Click       id=submitForm
    Get Text    //body  *=  Bevestig aanvraag
    ${ActivationCode}  Get Text  id=organisationActivationCode
    Set Suite Variable    ${ActivationCode}
    I can go back to form

Doctor form no otp code
    Go To   ${base_url}/arts
    Fill doctors form multiple OTP    ${FALSE}
    I can confirm the form

Doctor form more otp codes
    Go To   ${base_url}/arts
    Fill doctors form multiple OTP    ${TRUE}
    I can confirm the form

Doctor form back to form
    Go To   ${base_url}/arts
    Fill doctors form multiple OTP    ${FALSE}
    I can go back to form


* Keywords *
Setup harrie 7
    # Open Browser    # Alleen voor debug, uitzetten
    I set app_mode to: BRBA-SIGNUP
    Setup Database
    Set base url
    New Page    ${base_url}

Fill doctors form multiple OTP
    [Arguments]    ${MORE_OTP}
    Fill text   id=name  John
    Fill text   id=bsn  157473429
    Fill text   id=email  nuri.bayram@me.com
    Fill text   id=phone  0612345678
    Fill text   id=expected_vaccinations  1
    Fill text   id=delivery_name  del_name
    Fill text   id=delivery_zipcode  1054BW
    Fill text   id=delivery_house_number  0612345678
    IF  ${MORE_OTP}
        Click       id=type-otp
        Fill text   id=organisation-0-name  companyName
        Fill text   id=organisation-0-code  ${ActivationCode}
    ELSE
        Click       id=type-no-otp
        Fill text   id=practice_name  practice_name
        Fill text   id=commerce_number  66926416
        Fill text   id=zipcode  1054BW
        Fill text   id=house_number  74
        Fill text   id=practice_phone  0612345678
    END
    Click       id=submit
    Get Text   //body  *=  Bevestig aanvraag

I can confirm the form
    Click       id=confirmForm
    Get Text    .confirmation  *=  Uw aanvraag is succesvol ingediend

I can go back to form
    Click       id=backToForm  #ontvanger.pem nodig in public map
    Get Text    //body   *=    BRBA-accountaanvraag
