{{-- kole-react demo/pages/Profile.tsx (EditProfile) — $current: edit · password · photo --}}
@php
    use Workbench\App\Docs\DemoProfile;

    $p = fn (string $k) => t('pages.profile.texts.'.$k);
    $sec = fn (string $k) => t('pages.profile.sections.'.$k);
    $profile = DemoProfile::get();
    $menu = array_map(fn ($id, $f) => ['id' => $id, 'label' => t($f['label']), 'icon' => $f['icon'], 'href' => $f['route']], array_keys(DemoProfile::FORMS), DemoProfile::FORMS);
@endphp
<x-layouts.demo :title="t('pages.profile.title')">
    <x-kole::form :title="t('pages.profile.title')" icon="user" :breadcrumb="[['label' => t(DemoProfile::FORMS[$current]['label'])]]"
                  :action="route('demo.profile.'.$current)" back="/profile" :menu="$menu" :menu-title="$p('settings')" :active-menu="$current" :files="$current === 'photo'">
        <x-slot:actions>
            <x-kole::button :label="$p('viewProfile')" icon="eye" severity="secondary" appearance="text" href="/profile" />
        </x-slot:actions>

        @if ($current === 'edit')
            <x-kole::form-section :legend="$sec('editProfile')" icon="user-pen">
                <x-kole::text-field name="name" class="kl-col-2" :label="$p('name')" required :placeholder="$p('usersFullName')" :value="$profile['name']" />
                <x-kole::email-field name="email" class="kl-col-2" :label="$p('email')" required :placeholder="$p('usersPreferredEmail')" :value="$profile['email']" />
                <x-kole::cpf-field name="cpf" class="kl-col-2" :label="$p('cpf')" required :value="$profile['cpf']" />
                <x-kole::text-field name="nickname" class="kl-col-2" :label="$p('nickname')" required :placeholder="$p('whatYouPreferCalled')" :tooltip="$p('shownTeamGreetings')" :value="$profile['nickname']" />
            </x-kole::form-section>
        @elseif ($current === 'password')
            <x-kole::form-section :legend="$sec('changePassword')" icon="lock">
                <x-kole::password-field name="current_password" class="kl-col-2" :label="$p('currentPassword')" required :placeholder="$p('enterYourCurrentPassword')" :policy="null" autocomplete="current-password" />
                <div class="kl-col-2"></div>
                <x-kole::password-field name="password" id="new-password" class="kl-col-2" :label="$p('newPassword')" required strength autocomplete="new-password" :placeholder="$p('least8Characters')" />
                <x-kole::password-field name="password_confirmation" class="kl-col-2" :label="$p('confirmNewPassword')" required autocomplete="new-password" :placeholder="$p('repeatNewPassword')"
                                        :policy="null" match="new-password" :match-message="tc('As senhas não conferem')" />
            </x-kole::form-section>
        @else
            <x-kole::form-section :legend="$sec('profilePhoto')" icon="image">
                <div class="demo-profile-photo-current">
                    <x-kole::photo :name="tc($profile['name'])" :photos="$profile['photo']" size="md" />
                    <span>{{ tc('Foto atual') }}</span>
                </div>
                <x-kole::attachment-field name="photo" class="kl-col-3" :label="$p('chooseNewPhoto')" :tooltip="$p('jpgPngWebpUp')" accept="image/*" :multiple="false" :max-size="2 * 1024 * 1024" />
            </x-kole::form-section>
            <x-kole::form-section :legend="$sec('photoVisibility')" icon="eye">
                <x-kole::choice-group name="visiblePhoto" class="kl-col-full" appearance="radio" :label="$p('showMyPhotoTeam')" :value="$profile['visiblePhoto'] ? 'yes' : 'no'"
                                      :options="[['value' => 'yes', 'label' => $p('showTeam')], ['value' => 'no', 'label' => $p('dontShow')]]" />
            </x-kole::form-section>
        @endif
    </x-kole::form>
</x-layouts.demo>
