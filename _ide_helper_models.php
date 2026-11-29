<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string $action
 * @property string|null $details
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereAction($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereDetails($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|AuditLog whereUserId($value)
 */
	class AuditLog extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $parcel_id
 * @property string $doc_type
 * @property string $file_path
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Parcel $parcel
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereDocType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereParcelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Document whereUpdatedAt($value)
 */
	class Document extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $parcel_id
 * @property int $buyer_id
 * @property string $message
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $buyer
 * @property-read \App\Models\Parcel $parcel
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereBuyerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereParcelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Inquiry whereUpdatedAt($value)
 */
	class Inquiry extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $seller_id
 * @property string $parcel_number
 * @property string $title
 * @property string $county
 * @property string $location_description
 * @property numeric|null $latitude
 * @property numeric|null $longitude
 * @property numeric $size_acres
 * @property numeric $price
 * @property string|null $description
 * @property string $status
 * @property \Illuminate\Support\Carbon|null $submitted_at
 * @property \Illuminate\Support\Carbon|null $published_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Document> $documents
 * @property-read int|null $documents_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Inquiry> $inquiries
 * @property-read int|null $inquiries_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ParcelPhoto> $photos
 * @property-read int|null $photos_count
 * @property-read \App\Models\ParcelPhoto|null $primaryPhoto
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VerificationReport> $reports
 * @property-read int|null $reports_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\SavedParcel> $savedBy
 * @property-read int|null $saved_by_count
 * @property-read \App\Models\User $seller
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereCounty($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereLocationDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereParcelNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel wherePublishedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereSellerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereSizeAcres($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereSubmittedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Parcel whereUpdatedAt($value)
 */
	class Parcel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $parcel_id
 * @property string $file_path
 * @property int $is_primary
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Parcel $parcel
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto whereIsPrimary($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto whereParcelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ParcelPhoto whereUpdatedAt($value)
 */
	class ParcelPhoto extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Role whereName($value)
 */
	class Role extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $buyer_id
 * @property int $parcel_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $buyer
 * @property-read \App\Models\Parcel $parcel
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel whereBuyerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel whereParcelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|SavedParcel whereUpdatedAt($value)
 */
	class SavedParcel extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $role_id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $phone
 * @property string $status
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Parcel> $parcels
 * @property-read int|null $parcels_count
 * @property-read \App\Models\Role $role
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRoleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property string $message
 * @property int $is_read
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification whereIsRead($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|UserNotification whereUserId($value)
 */
	class UserNotification extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $parcel_id
 * @property int $officer_id
 * @property string $decision
 * @property string $comments
 * @property array<array-key, mixed>|null $checklist
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User $officer
 * @property-read \App\Models\Parcel $parcel
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereChecklist($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereComments($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereDecision($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereOfficerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereParcelId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VerificationReport whereUpdatedAt($value)
 */
	class VerificationReport extends \Eloquent {}
}

