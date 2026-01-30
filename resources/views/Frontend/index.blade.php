@extends('Frontend.layout.main')


@section('content')
        <!--====== App Content ======-->
        <div class="app-content">

            @include('Frontend.slider')



            @include('Frontend.index_section.index_section_1')
            @include('Frontend.index_section.index_section_2')
            @include('Frontend.index_section.index_section_3')
            @include('Frontend.index_section.index_section_4')
            @include('Frontend.index_section.index_section_5')
            @include('Frontend.index_section.index_section_6')
            @include('Frontend.index_section.index_section_7')
            @include('Frontend.index_section.index_section_8')
            @include('Frontend.index_section.index_section_9')

            @include('Frontend.index_section.index_section_11')
            {{-- @include('Frontend.index_section.index_section_12') --}}


        </div>
        <!--====== End - App Content ======-->
 @endsection
