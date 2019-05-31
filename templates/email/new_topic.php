<?php if ( ! defined( 'ABSPATH' ) ) exit; ?>

<div style="max-width: 560px;padding: 20px;background: #ffffff;border-radius: 5px;margin:40px auto;font-family: Open Sans,Helvetica,Arial;font-size: 15px;color: #666;">

    <div style="color: #444444;font-weight: normal;">
        <div style="text-align: center;font-weight:600;font-size:26px;padding: 10px 0;border-bottom: solid 3px #eeeeee;">{{site_name}}</div>
        <div style="clear:both"></div>
    </div>

    <div style="padding: 0 30px 10px 30px;border-bottom: 3px solid #eeeeee;">

        <div style="padding: 10px 0 30px 0;font-size: 20px;text-align: center;line-height: 40px;"><a href="{{topic_author_url}}">{{topic_author_name}}</a> created new topic <a href="{{topic_url}}">{{topic_title}}</a></div>

        <div style="padding: 0 0 30px 0;color: #444;font-size: 14px;">
            {{topic_content}}
        </div>

        <div style="padding: 0 0 10px 0;">
            <div style="font-size: 12px;">
                You are receiving this email because you subscribed to <a href="{{forum_url}}">{{forum_name}}</a> forum.<br />
                <a href="{{login_url}}">Login</a> and visit the forum to unsubscribe from these emails.
            </div>
        </div>
    </div>

    <div style="color: #999;padding: 20px 30px">

        <div style="">Thank you!</div>
        <div style="">The <a href="{{site_url}}" style="color: #3ba1da;text-decoration: none;">{{site_name}}</a> Team</div>

    </div>

</div>