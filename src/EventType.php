<?php

declare(strict_types=1);

namespace Reflys\Api;

/** Webhook event type names (the event's `type` and the `Reflys-Event` header). */
final class EventType
{
    public const MESSAGE_RECEIVED = 'message.received';
    public const MESSAGE_SENT = 'message.sent';
    public const MESSAGE_STATUS = 'message.status';
    public const CONVERSATION_OPENED = 'conversation.opened';
    public const CONVERSATION_CLOSED = 'conversation.closed';
    public const CONVERSATION_ASSIGNED = 'conversation.assigned';
    public const CONVERSATION_HUMAN_TAKEOVER = 'conversation.human_takeover';
    public const CONTACT_CREATED = 'contact.created';
    public const CONTACT_UPDATED = 'contact.updated';
    public const CONTACT_DELETED = 'contact.deleted';
    public const CONTACT_TAG_ADDED = 'contact.tag_added';
    public const CONTACT_TAG_REMOVED = 'contact.tag_removed';
    public const CONTACT_OPTED_OUT = 'contact.opted_out';
    public const CONTACT_OPTED_IN = 'contact.opted_in';
    public const FORM_SUBMITTED = 'form.submitted';
    public const COMMENT_RECEIVED = 'comment.received';
    public const ORDER_ATTRIBUTED = 'order.attributed';
    public const COUPON_ISSUED = 'coupon.issued';
    public const PAYMENT_RECEIVED = 'payment.received';
    public const BOOKING_CREATED = 'booking.created';
    public const BOOKING_UPDATED = 'booking.updated';
    public const BOOKING_RESCHEDULED = 'booking.rescheduled';
    public const BOOKING_CANCELED = 'booking.canceled';
    public const BOOKING_NO_SHOW = 'booking.no_show';
    public const BOOKING_COMPLETED = 'booking.completed';
    public const BOOKING_WAITLIST_JOINED = 'booking.waitlist_joined';
    public const BOOKING_SEAT_OFFERED = 'booking.seat_offered';
    public const BOOKING_SEAT_CLAIMED = 'booking.seat_claimed';
    public const PACKAGE_CREATED = 'package.created';
    public const PACKAGE_USED = 'package.used';
    public const PACKAGE_LOW = 'package.low';
    public const PACKAGE_USED_UP = 'package.used_up';
    public const PACKAGE_EXPIRED = 'package.expired';
    public const PACKAGE_CANCELLED = 'package.cancelled';
    public const MEMBER_CREATED = 'member.created';
    public const MEMBER_UPDATED = 'member.updated';
    public const MEMBER_DELETED = 'member.deleted';
    public const SHIFT_CREATED = 'shift.created';
    public const SHIFT_CONFIRMED = 'shift.confirmed';
    public const SHIFT_DECLINED = 'shift.declined';
    public const SHIFT_UNCONFIRMED = 'shift.unconfirmed';
    public const SHIPMENT_INSTRUCTION = 'shipment.instruction';
    public const ORDER_CREATED = 'order.created';
    public const ORDER_UPDATED = 'order.updated';
    public const ORDER_REFUNDED = 'order.refunded';
    public const CHECKOUT_ABANDONED = 'checkout.abandoned';
    public const CAMPAIGN_FINISHED = 'campaign.finished';
    public const AUTOMATION_FINISHED = 'automation.finished';
    public const TEMPLATE_CREATED = 'template.created';
    public const TEMPLATE_UPDATED = 'template.updated';
    public const TEMPLATE_SUBMITTED = 'template.submitted';
    public const TEMPLATE_APPROVED = 'template.approved';
    public const TEMPLATE_REJECTED = 'template.rejected';
    public const TEMPLATE_PAUSED = 'template.paused';
    public const TEMPLATE_ARCHIVED = 'template.archived';
    public const PING = 'ping';

    /** All event type names. */
    public const ALL = [
        self::MESSAGE_RECEIVED,
        self::MESSAGE_SENT,
        self::MESSAGE_STATUS,
        self::CONVERSATION_OPENED,
        self::CONVERSATION_CLOSED,
        self::CONVERSATION_ASSIGNED,
        self::CONVERSATION_HUMAN_TAKEOVER,
        self::CONTACT_CREATED,
        self::CONTACT_UPDATED,
        self::CONTACT_DELETED,
        self::CONTACT_TAG_ADDED,
        self::CONTACT_TAG_REMOVED,
        self::CONTACT_OPTED_OUT,
        self::CONTACT_OPTED_IN,
        self::FORM_SUBMITTED,
        self::COMMENT_RECEIVED,
        self::ORDER_ATTRIBUTED,
        self::COUPON_ISSUED,
        self::PAYMENT_RECEIVED,
        self::BOOKING_CREATED,
        self::BOOKING_UPDATED,
        self::BOOKING_RESCHEDULED,
        self::BOOKING_CANCELED,
        self::BOOKING_NO_SHOW,
        self::BOOKING_COMPLETED,
        self::BOOKING_WAITLIST_JOINED,
        self::BOOKING_SEAT_OFFERED,
        self::BOOKING_SEAT_CLAIMED,
        self::PACKAGE_CREATED,
        self::PACKAGE_USED,
        self::PACKAGE_LOW,
        self::PACKAGE_USED_UP,
        self::PACKAGE_EXPIRED,
        self::PACKAGE_CANCELLED,
        self::MEMBER_CREATED,
        self::MEMBER_UPDATED,
        self::MEMBER_DELETED,
        self::SHIFT_CREATED,
        self::SHIFT_CONFIRMED,
        self::SHIFT_DECLINED,
        self::SHIFT_UNCONFIRMED,
        self::SHIPMENT_INSTRUCTION,
        self::ORDER_CREATED,
        self::ORDER_UPDATED,
        self::ORDER_REFUNDED,
        self::CHECKOUT_ABANDONED,
        self::CAMPAIGN_FINISHED,
        self::AUTOMATION_FINISHED,
        self::TEMPLATE_CREATED,
        self::TEMPLATE_UPDATED,
        self::TEMPLATE_SUBMITTED,
        self::TEMPLATE_APPROVED,
        self::TEMPLATE_REJECTED,
        self::TEMPLATE_PAUSED,
        self::TEMPLATE_ARCHIVED,
        self::PING,
    ];
}
