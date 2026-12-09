<%-- Review-invitation email (first send and reminder). Used when silvershop/core provides the shell; otherwise ReviewInvitationEmailStandalone.ss.
     Rides core's shared shop-email shell (SilverShop\Includes\OrderEmailHeader / OrderEmailFooter), so it has the
     same header, footer and look as the other shop emails; overriding the shell restyles them all. --%>
<% include SilverShop\Includes\OrderEmailHeader Modifier="review-invitation" %>
                        <tr>
                            <th class="silvershop-email__title-cell" scope="col" colspan="2">
                                <% if $SiteConfig.ShopEmailBrand %>$SiteConfig.ShopEmailBrand<% else %><span class="silvershop-email__brand">$SiteConfig.Title</span><% end_if %>
                                <h1 class="silvershop-email__title"><% if $IsReminder %><%t SilverShop\Reviews.EmailReminderTitle "A reminder to review your order" %><% else %><%t SilverShop\Reviews.EmailTitle "Review your order" %><% end_if %></h1>
                            </th>
                        </tr>
                        <tr>
                            <td class="silvershop-email__intro silvershop-typography" colspan="2">
                                <% include SilverShop\Reviews\Email\ReviewInvitationEmailBody %>
                            </td>
                        </tr>
<% include SilverShop\Includes\OrderEmailFooter %>
