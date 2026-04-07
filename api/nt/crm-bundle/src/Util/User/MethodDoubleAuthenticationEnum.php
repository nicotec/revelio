<?php

namespace Nicotec\CrmBundle\Util\User;

enum MethodDoubleAuthenticationEnum: string
{
    case email = 'email';
    case sms = 'sms';
    case google_authenticator = 'google_authenticator';
}
