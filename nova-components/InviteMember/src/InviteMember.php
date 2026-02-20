<?php

namespace Vendor\InviteMember;

use Formfeed\ResourceCards\ResourceCard;

class InviteMember extends ResourceCard 
{
    public $width = 'full';

    public function component()
    {
        return 'invite-member';
    }
}
