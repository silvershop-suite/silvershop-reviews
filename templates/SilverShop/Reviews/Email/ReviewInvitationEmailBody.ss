<%-- The body of the email, shared by ReviewInvitationEmail.ss (core's email shell) and ReviewInvitationEmailStandalone.ss. --%>
<p><% if $IsReminder %><%t SilverShop\Reviews.EmailReminderIntro "A quick reminder — we'd still love to hear what you think of your recent order." %><% else %><%t SilverShop\Reviews.EmailIntro "Thanks for shopping with us! We'd love to hear what you think." %><% end_if %></p>
<p><%t SilverShop\Reviews.EmailAsk "Please take a moment to review the products you bought:" %></p>
<ul style="margin:0 0 22px;padding-left:20px;">
    <% loop $Products %><li style="margin:4px 0;"><% if $Link %><a href="$Link">$Title</a><% else %>$Title<% end_if %></li><% end_loop %>
</ul>
<p style="margin:22px 0;"><a class="silvershop-email__btn" href="$ReviewLink"><%t SilverShop\Reviews.EmailButton "Write your review" %></a></p>
<p class="silvershop-email__muted" style="font-size:12px;color:#888888;">
    <%t SilverShop\Reviews.EmailOptOutLead "Not interested?" %>
    <a href="$UnsubscribeLink"><%t SilverShop\Reviews.EmailOptOutLink "Don't send me review invitations for this order" %></a>.
</p>
