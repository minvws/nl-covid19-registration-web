* Settings *
Library     JSONSchemaLibrary   ${CURDIR}/../json_schemas
Library     RabbitMq


* Keywords *
Connect To RabbitMQ
    Create Rabbitmq Connection      127.0.0.1  15672  5672    guest    guest    alias=rmq  vhost=/
    Create Exchange                 events     topic  durable=True

I add queue to RabbitMQ
    [Arguments]     ${QUEUE_NAME}
    Create Queue    ${QUEUE_NAME}
    Purge Queue     ${QUEUE_NAME}
    Binding Exchange With Queue     events    ${QUEUE_NAME}    brba.${QUEUE_NAME}
    ${Q_MSG}        Get Message     ${QUEUE_NAME}  999  false  auto
    ${MSG_COUNT}    Get Length      ${Q_MSG}
    Should Be True  ${MSG_COUNT} == 0
    ...    Error, found messages in queue: ${QUEUE_NAME}, purge failed!
    sleep  0.5s  # not sure why its needed but it solves all issues/instability

I see messages in RabbitMQ
    [Arguments]     ${QUEUE_NAME}   ${EXPECTED_AMOUNT}=1
    ${MESSAGES}     Get Message     queue_name=${QUEUE_NAME}   count=999  requeue=false  encoding=auto
    ${MSG_COUNT}    Get Length      ${MESSAGES}
    Should Be True  ${MSG_COUNT} == ${EXPECTED_AMOUNT}
    ...    Expected ${EXPECTED_AMOUNT} message in RabbitMQ, but found: ${MSG_COUNT}. Messages found: ${MESSAGES}
    Set Test Variable   ${RMQ_MESSAGES}    ${MESSAGES}

I validate RabbitMQ message
    [Arguments]    ${SCHEMA}
    FOR  ${MESSAGE}  IN  @{RMQ_MESSAGES}
        ${MSG_PAYLOAD}  Evaluate     json.loads($MESSAGE["payload"])
        Log Dictionary  ${MSG_PAYLOAD}
        Validate Json   ${SCHEMA}    ${MSG_PAYLOAD}
    END
