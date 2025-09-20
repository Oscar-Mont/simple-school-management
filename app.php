<?php

require_once 'classes/SchoolMember.php';

$member = new SchoolMember(1, "Oscar", "Monteverde", "oscaremail.com");
$member->printProfile();