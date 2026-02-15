<x-app-layout>
    <x-slot name="header" :value="$settings['header'] ?? ''">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('admin.subscriptions') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('dashboard.settings') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <h3 class="font-semibold text-xl text-gray-800 leading-tight">Home</h3>
                        {{-- logo --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="site_logo" :value="__('Site Logo')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="site_logo" class="block mt-1 w-full" type="file"
                                    name="site_logo" />
                                <x-input-error :messages="$errors->get('site_logo')" class="mt-2" />
                                @if (isset($settings['site_logo']))
                                    <img src="{{ asset($settings['site_logo']) }}" alt="" width="80"
                                        class="p-0.5 mt-1 border rounded">
                                @endif
                            </div>
                        </div>
                        {{-- sm_title1  --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="sm_title1" :value="__('Title 1')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="sm_title1" class="block mt-1 w-full" type="text" name="sm_title1"
                                    :value="$settings['sm_title1'] ?? ''" />
                                <x-input-error :messages="$errors->get('sm_title1')" class="mt-2" />
                            </div>
                        </div>
                        {{-- sm_title2 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="sm_title2" :value="__('Title 2')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="sm_title2" class="block mt-1 w-full" type="text" name="sm_title2"
                                    :value="$settings['sm_title2'] ?? ''" />
                                <x-input-error :messages="$errors->get('sm_title2')" class="mt-2" />
                            </div>
                        </div>
                        {{-- big_title --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="big_title" :value="__('Big Title')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="big_title" class="block mt-1 w-full" type="text"
                                    name="big_title" :value="$settings['big_title'] ?? ''" />
                                <x-input-error :messages="$errors->get('big_title')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn1_text --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn1_home_text" :value="__('Button 1 Text')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn1_home_text" class="block mt-1 w-full" type="text"
                                    name="btn1_home_text" :value="$settings['btn1_home_text'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn1_home_text')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn1_home_link --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn1_home_link" :value="__('Button 1 Link')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn1_home_link" class="block mt-1 w-full" type="text"
                                    name="btn1_home_link" :value="$settings['btn1_home_link'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn1_home_link')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn2_home_text --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn2_home_text" :value="__('Button 2 Text')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn2_home_text" class="block mt-1 w-full" type="text"
                                    name="btn2_home_text" :value="$settings['btn2_home_text'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn2_home_text')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn2_home_link --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn2_home_link" :value="__('Button 2 Link')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn2_home_link" class="block mt-1 w-full" type="text"
                                    name="btn2_home_link" :value="$settings['btn2_home_link'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn2_home_link')" class="mt-2" />
                            </div>
                        </div>
                        {{-- image home --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="image_home" :value="__('Image Home')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="image_home" class="block mt-1 w-full" type="file"
                                    name="image_home" />
                                <x-input-error :messages="$errors->get('image_home')" class="mt-2" />
                                @if (isset($settings['image_home']))
                                    <img src="{{ asset($settings['image_home']) }}" alt="" width="80"
                                        class="p-0.5 mt-1 border rounded">
                                @endif
                            </div>
                        </div>

                        <hr class="mt-4">

                        <h3 class="font-semibold text-xl text-gray-800 leading-tight mt-4">About</h3>

                        {{-- title_about --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title_about" :value="__('Title')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title_about" class="block mt-1 w-full" type="text"
                                    name="title_about"
                                    :value="$settings['title_about'] ?? ''" />
                                <x-input-error :messages="$errors->get('title_about')" class="mt-2" />
                            </div>
                        </div>
                        {{-- content1_about --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="content1_about" :value="__('Content 1 About')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="content1_about" class="block mt-1 w-full" type="text"
                                    name="content1_about"
                                    :value="$settings['content1_about'] ?? ''" />
                                <x-input-error :messages="$errors->get('content1_about')" class="mt-2" />
                            </div>
                        </div>
                        {{-- content2_about --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="content2_about" :value="__('content2_about')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="content2_about" class="block mt-1 w-full" type="text"
                                    name="content2_about"
                                    :value="$settings['content2_about'] ?? ''" />
                                <x-input-error :messages="$errors->get('content2_about')" class="mt-2" />
                            </div>
                        </div>
                        <h4 class="font-semibold text-xl text-gray-700 mt-2 ml-6">Social Media Links</h4>

                        {{-- btn1_about_link --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn1_about_link" :value="__('Button 1 link')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn1_about_link" class="block mt-1 w-full" type="text"
                                    name="btn1_about_link"
                                    :value="$settings['btn1_about_link'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn1_about_link')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn2_about_link --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn2_about_link" :value="__('Button 2 link')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn2_about_link" class="block mt-1 w-full" type="text"
                                    name="btn2_about_link"
                                    :value="$settings['btn2_about_link'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn2_about_link')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn2_about_link --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn3_about_link" :value="__('Button 3 link')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn3_about_link" class="block mt-1 w-full" type="text"
                                    name="btn3_about_link"
                                    :value="$settings['btn3_about_link'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn3_about_link')" class="mt-2" />
                            </div>
                        </div>

                        <hr class="mt-4">

                        <h3 class="font-semibold text-xl text-gray-800 leading-tight mt-4">Footer</h3>

                        {{-- link1_footer --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="link1_footer" :value="__('Link 1 Footer')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="link1_footer" class="block mt-1 w-full" type="text"
                                    name="link1_footer"
                                    :value="$settings['link1_footer'] ?? ''" />
                                <x-input-error :messages="$errors->get('link1_footer')" class="mt-2" />
                            </div>
                        </div>
                        {{-- link2_footer --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="link2_footer" :value="__('Link 2 Footer')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="link2_footer" class="block mt-1 w-full" type="text"
                                    name="link2_footer"
                                    :value="$settings['link2_footer'] ?? ''" />
                                <x-input-error :messages="$errors->get('link2_footer')" class="mt-2" />
                            </div>
                        </div>
                        {{-- link3_footer --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="link3_footer" :value="__('Link 3 Footer')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="link3_footer" class="block mt-1 w-full" type="text"
                                    name="link3_footer"
                                    :value="$settings['link3_footer'] ?? ''" />
                                <x-input-error :messages="$errors->get('link3_footer')" class="mt-2" />
                            </div>
                        </div>

                        <hr class="mt-4">

                        <h3 class="font-semibold text-xl text-gray-800 leading-tight mt-4">Resume</h3>

                        {{-- general_title --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="general_title" :value="__('General Title')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="general_title" class="block mt-1 w-full" type="text"
                                    name="general_title"
                                    :value="$settings['general_title'] ?? ''" />
                                <x-input-error :messages="$errors->get('general_title')" class="mt-2" />
                            </div>
                        </div>
                        {{-- title1 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title1_resume" :value="__('Title 1')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title1_resume" class="block mt-1 w-full" type="text"
                                    name="title1_resume"
                                    :value="$settings['title1_resume'] ?? ''" />
                                <x-input-error :messages="$errors->get('title1_resume')" class="mt-2" />
                            </div>
                        </div>
                        {{-- title2 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title2_resume" :value="__('Title 2 ')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title2_resume" class="block mt-1 w-full" type="text"
                                    name="title2_resume"
                                    :value="$settings['title2_resume'] ?? ''" />
                                <x-input-error :messages="$errors->get('title2_resume')" class="mt-2" />
                            </div>
                        </div>
                        {{-- title3 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title3_resume" :value="__('Title 3')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title3_resume" class="block mt-1 w-full" type="text"
                                    name="title3_resume"
                                    :value="$settings['title3_resume'] ?? ''" />
                                <x-input-error :messages="$errors->get('title3_resume')" class="mt-2" />
                            </div>
                        </div>
                        {{-- title4 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title4_resume" :value="__('Title 4')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title4_resume" class="block mt-1 w-full" type="text"
                                    name="title4_resume"
                                    :value="$settings['title4_resume'] ?? ''" />
                                <x-input-error :messages="$errors->get('title4_resume')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn1_text_resume --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn1_resume_text" :value="__('Button 1 Text')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn1_resume_text" class="block mt-1 w-full" type="text"
                                    name="btn1_resume_text" :value="$settings['btn1_resume_text'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn1_resume_text')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn1_resume_link --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn1_resume_link" :value="__('Button 1 Link')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn1_resume_link" class="block mt-1 w-full" type="text"
                                    name="btn1_resume_link" :value="$settings['btn1_resume_link'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn1_resume_link')" class="mt-2" />
                            </div>
                        </div>

                        <hr class="mt-4">

                        <h3 class="font-semibold text-xl text-gray-800 leading-tight mt-4">Project</h3>

                        {{-- title_project --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title_project" :value="__('Title')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title_project" class="block mt-1 w-full" type="text"
                                    name="title_project"
                                    :value="$settings['title_project'] ?? ''" />
                                <x-input-error :messages="$errors->get('title_project')" class="mt-2" />
                            </div>
                        </div>

                        <h4 class="font-semibold text-xl text-gray-700 mt-2 ml-6">Contact</h4>

                        {{-- title1 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="title_contact_project" :value="__('Title ')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="title_contact_project" class="block mt-1 w-full" type="text"
                                    name="title_contact_project"
                                    :value="$settings['title_contact_project'] ?? ''" />
                                <x-input-error :messages="$errors->get('title_contact_project')" class="mt-2" />
                            </div>
                        </div>
                        {{-- btn_pro1 --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn_text_pro" :value="__('Button text ')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn_text_pro" class="block mt-1 w-full" type="text"
                                    name="btn_text_pro"
                                    :value="$settings['btn_text_pro'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn_text_pro')" class="mt-2" />
                            </div>
                        </div>
                        {{-- titlelink --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="btn_link_pro" :value="__('Button link ')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="btn_link_pro" class="block mt-1 w-full" type="text"
                                    name="btn_link_pro"
                                    :value="$settings['btn_link_pro'] ?? ''" />
                                <x-input-error :messages="$errors->get('btn_link_pro')" class="mt-2" />
                            </div>
                        </div>


                        <hr class="mt-4">

                        <h3 class="font-semibold text-xl text-gray-800 leading-tight mt-4">Contact</h3>

                        {{-- contact_title_big --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="big_title_contact" :value="__('Big Title')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="big_title_contact" class="block mt-1 w-full" type="text"
                                    name="big_title_contact"
                                    :value="$settings['big_title_contact'] ?? ''" />
                                <x-input-error :messages="$errors->get('big_title_contact')" class="mt-2" />
                            </div>
                        </div>
                        {{-- contact_title_sm --}}
                        <div class="grid grid-cols-3 md:max-w-2xl items-center mt-4">
                            <div>
                                <x-input-label for="sm_title_contact" :value="__('Small Title')" class="!text-base" />
                            </div>
                            <div class="col-span-2">
                                <x-text-input id="sm_title_contact" class="block mt-1 w-full" type="text"
                                    name="sm_title_contact"
                                    :value="$settings['sm_title_contact'] ?? ''" />
                                <x-input-error :messages="$errors->get('sm_title_contact')" class="mt-2" />
                            </div>
                        </div>
                        <x-primary-button class="mt-4">Save</x-primary-button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
