<?php

namespace App;

enum CommentStatus : string
{
    case Pending= "pending";
    case Approved ='approved';
}
