@php
  $allTemplates = \App\Http\Controllers\user\CvBuilderController::getTemplatesList();
  $tplKey = (!empty($resume->template) && isset($allTemplates[$resume->template])) ? $resume->template : 'emerald_startup';
  $tpl = $allTemplates[$tplKey];
  $layout = $tpl['layout'] ?? 'sidebar_left';
  $themeColor = $resume->theme_color ?: ($tpl['primary_color'] ?? '#00b14f');
  $accentColor = $tpl['accent_color'] ?? '#4ade80';

  $parsed = $resume->parsedSections();
  $projects = $parsed['projects'];
  $activities = $parsed['activities'];
  $languages = $parsed['languages'];
  $references = $parsed['references'];
  $meta = $parsed['meta'];
  $cvLang = $meta['lang'] ?? 'vi';
  $hobby = $meta['hobby'] ?? '';
  $showQr = array_key_exists('show_qr', $meta) ? (bool) $meta['show_qr'] : true;
  $fontFamily = !empty($meta['font']) ? $meta['font'] : ($tpl['font'] ?? 'Lexend');
  $qrTargetUrl = route('cv.preview', $resume->id);
  $qrImgUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&margin=4&data=' . urlencode($qrTargetUrl);

  $avatarSrc = $resume->avatar
      ? (\Illuminate\Support\Str::startsWith($resume->avatar, 'http')
          ? $resume->avatar
          : asset('assets/user/cv_avatars/' . $resume->avatar))
      : asset('assets/user/images/avatar_silhouette.svg');

  $experiences = is_array($resume->experience_data) ? $resume->experience_data : [];
  $educations = is_array($resume->education_data) ? $resume->education_data : [];
  $skills = is_array($resume->skills_data) ? $resume->skills_data : [];
  $certs = is_array($resume->certifications_data) ? $resume->certifications_data : [];

  $L = $cvLang === 'en' ? [
      'contact' => 'CONTACT INFO',
      'objective' => 'CAREER OBJECTIVE',
      'experience' => 'WORK EXPERIENCE',
      'education' => 'EDUCATION',
      'projects' => 'KEY PROJECTS',
      'skills' => 'PROFESSIONAL SKILLS',
      'languages' => 'LANGUAGES',
      'certs' => 'CERTIFICATIONS & AWARDS',
      'activities' => 'ACTIVITIES',
      'hobby' => 'INTERESTS',
      'references' => 'REFERENCES',
  ] : [
      'contact' => 'THÔNG TIN LIÊN HỆ',
      'objective' => 'MỤC TIÊU NGHỀ NGHIỆP',
      'experience' => 'KINH NGHIỆM LÀM VIỆC',
      'education' => 'TRÌNH ĐỘ HỌC VẤN',
      'projects' => 'DỰ ÁN TIÊU BIỂU',
      'skills' => 'KỸ NĂNG CHUYÊN MÔN',
      'languages' => 'NGOẠI NGỮ',
      'certs' => 'CHỨNG CHỈ & GIẢI THƯỞNG',
      'activities' => 'HOẠT ĐỘNG NGOẠI KHÓA',
      'hobby' => 'SỞ THÍCH',
      'references' => 'NGƯỜI THAM CHIẾU',
  ];
@endphp

<div class="cv-a4 cv-layout-{{ $layout }} cv-template-{{ $tplKey }}"
     style="--cv-theme: {{ $themeColor }}; --cv-sidebar-bg: {{ $themeColor }}; --cv-accent: {{ $accentColor }}; font-family: '{{ $fontFamily }}', sans-serif;">

  @if($layout === 'sidebar_left' || $layout === 'sidebar_right')
    {{-- LAYOUT 1 & 2: SIDEBAR LEFT / SIDEBAR RIGHT --}}
    <div class="cva-sidebar">
      <div class="cva-avatar-wrap">
        <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}">
      </div>

      <div class="cva-sb-title">{{ $L['contact'] }}</div>
      @if($resume->phone)<div class="cva-contact-item"><i class="fa fa-phone"></i><span>{{ $resume->phone }}</span></div>@endif
      @if($resume->email)<div class="cva-contact-item"><i class="fa fa-envelope"></i><span>{{ $resume->email }}</span></div>@endif
      @if($resume->birthday)<div class="cva-contact-item"><i class="fa fa-calendar"></i><span>{{ $resume->birthday }}</span></div>@endif
      @if($resume->gender)<div class="cva-contact-item"><i class="fa fa-user"></i><span>{{ $resume->gender }}</span></div>@endif
      @if($resume->address)<div class="cva-contact-item"><i class="fa fa-map-marker"></i><span>{{ $resume->address }}</span></div>@endif
      @if($resume->website)<div class="cva-contact-item"><i class="fa fa-globe"></i><span>{{ $resume->website }}</span></div>@endif

      @if(!empty($skills))
        <div class="cva-sb-title">{{ $L['skills'] }}</div>
        @foreach($skills as $sk)
          @php $lvl = intval($sk['level'] ?? 80); @endphp
          <div style="margin-bottom: 8px;">
            <div style="display:flex; justify-content:space-between; font-size:11.5px; color:#f1f5f9; margin-bottom:2px;">
              <span>{{ $sk['name'] ?? '' }}</span><span>{{ $lvl }}%</span>
            </div>
            <div style="height:4px; background:rgba(255,255,255,0.22); border-radius:2px;">
              <div style="height:100%; width:{{ $lvl }}%; background:var(--cv-accent); border-radius:2px;"></div>
            </div>
          </div>
        @endforeach
      @endif

      @if(!empty($languages))
        <div class="cva-sb-title">{{ $L['languages'] }}</div>
        @foreach($languages as $lg)
          <div style="font-size:11.5px; color:#f1f5f9; margin-bottom:5px; display:flex; justify-content:space-between; gap:6px;">
            <span style="font-weight:600;">{{ $lg['name'] }}</span>
            @if(!empty($lg['level']))<span style="opacity:0.85;">{{ $lg['level'] }}</span>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($certs))
        <div class="cva-sb-title">{{ $L['certs'] }}</div>
        @foreach($certs as $cr)
          <div style="margin-bottom:8px;">
            <div style="font-size:11.8px; font-weight:700; color:#fff;">{{ $cr['name'] ?? '' }}</div>
            <div style="font-size:11px; color:rgba(255,255,255,0.8);">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' · ' . $cr['year'] : '' }}</div>
          </div>
        @endforeach
      @endif

      @if(!empty($hobby))
        <div class="cva-sb-title">{{ $L['hobby'] }}</div>
        <div style="font-size:11.5px; color:rgba(255,255,255,0.9); white-space:pre-wrap;">{{ $hobby }}</div>
      @endif
    </div>

    <div class="cva-main">
      <div class="cva-name">{{ $resume->fullname }}</div>
      <div class="cva-jobtitle">{{ $resume->candidate_title }}</div>

      @if(!empty($resume->objective))
        <div class="cva-sec-title">{{ $L['objective'] }}</div>
        <div class="cva-objective">{{ $resume->objective }}</div>
      @endif

      @if(!empty($experiences))
        <div class="cva-sec-title">{{ $L['experience'] }}</div>
        @foreach($experiences as $exp)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $exp['position'] ?? '' }}</div>
              @if(!empty($exp['period']))<div class="cva-item-period"><i class="fa fa-clock-o me-1"></i>{{ $exp['period'] }}</div>@endif
            </div>
            <div class="cva-item-sub">{{ $exp['company'] ?? '' }}</div>
            @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($projects))
        <div class="cva-sec-title">{{ $L['projects'] }}</div>
        @foreach($projects as $pr)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
              @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
            </div>
            @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
            @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($educations))
        <div class="cva-sec-title">{{ $L['education'] }}</div>
        @foreach($educations as $edu)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
              @if(!empty($edu['period']))<div class="cva-item-period"><i class="fa fa-calendar me-1"></i>{{ $edu['period'] }}</div>@endif
            </div>
            <div class="cva-item-sub">{{ $edu['major'] ?? '' }}</div>
            @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($activities))
        <div class="cva-sec-title">{{ $L['activities'] }}</div>
        @foreach($activities as $act)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $act['name'] ?? '' }}</div>
              @if(!empty($act['period']))<div class="cva-item-period">{{ $act['period'] }}</div>@endif
            </div>
            @if(!empty($act['role']))<div class="cva-item-sub">{{ $act['role'] }}</div>@endif
            @if(!empty($act['description']))<div class="cva-item-desc">{{ $act['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($references))
        <div class="cva-sec-title">{{ $L['references'] }}</div>
        @foreach($references as $ref)
          <div style="font-size:11.8px; margin-bottom:5px;">
            <strong>{{ $ref['name'] }}</strong>@if(!empty($ref['info'])) — <span style="color:#475569;">{{ $ref['info'] }}</span>@endif
          </div>
        @endforeach
      @endif
    </div>

  @elseif($layout === 'header_banner')
    {{-- LAYOUT 3: HEADER BANNER --}}
    <div class="cva-banner-top">
      <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}" class="cva-banner-avatar">
      <div style="flex:1;">
        <div class="cva-banner-name">{{ $resume->fullname }}</div>
        <div class="cva-banner-title">{{ $resume->candidate_title }}</div>
        <div class="cva-banner-contact">
          @if($resume->email)<span><i class="fa fa-envelope"></i> {{ $resume->email }}</span>@endif
          @if($resume->phone)<span><i class="fa fa-phone"></i> {{ $resume->phone }}</span>@endif
          @if($resume->birthday)<span><i class="fa fa-calendar"></i> {{ $resume->birthday }}</span>@endif
          @if($resume->gender)<span><i class="fa fa-user"></i> {{ $resume->gender }}</span>@endif
          @if($resume->address)<span><i class="fa fa-map-marker"></i> {{ $resume->address }}</span>@endif
          @if($resume->website)<span><i class="fa fa-globe"></i> {{ $resume->website }}</span>@endif
        </div>
      </div>
    </div>
    <div class="cva-banner-body">
      <div>
        @if(!empty($skills))
          <div class="cva-sec-title">{{ $L['skills'] }}</div>
          @foreach($skills as $sk)
            @php $lvl = intval($sk['level'] ?? 80); @endphp
            <div style="margin-bottom:8px;">
              <div style="display:flex; justify-content:space-between; font-size:11.5px; margin-bottom:2px;">
                <span>{{ $sk['name'] ?? '' }}</span><span>{{ $lvl }}%</span>
              </div>
              <div style="height:4px; background:#e2e8f0; border-radius:2px;">
                <div style="height:100%; width:{{ $lvl }}%; background:var(--cv-theme); border-radius:2px;"></div>
              </div>
            </div>
          @endforeach
        @endif

        @if(!empty($educations))
          <div class="cva-sec-title">{{ $L['education'] }}</div>
          @foreach($educations as $edu)
            <div class="cva-item">
              <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
              <div class="cva-item-sub">{{ $edu['major'] ?? '' }}</div>
              @if(!empty($edu['period']))<div class="cva-item-period">{{ $edu['period'] }}</div>@endif
              @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($languages))
          <div class="cva-sec-title">{{ $L['languages'] }}</div>
          @foreach($languages as $lg)
            <div style="font-size:11.8px; margin-bottom:5px; display:flex; justify-content:space-between;">
              <strong>{{ $lg['name'] }}</strong><span style="color:#64748b;">{{ $lg['level'] ?? '' }}</span>
            </div>
          @endforeach
        @endif

        @if(!empty($certs))
          <div class="cva-sec-title">{{ $L['certs'] }}</div>
          @foreach($certs as $cr)
            <div class="cva-item">
              <div style="font-weight:700;">{{ $cr['name'] ?? '' }}</div>
              <div style="font-size:11px; color:#64748b;">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' · ' . $cr['year'] : '' }}</div>
            </div>
          @endforeach
        @endif

        @if(!empty($hobby))
          <div class="cva-sec-title">{{ $L['hobby'] }}</div>
          <div class="cva-item-desc">{{ $hobby }}</div>
        @endif
      </div>

      <div>
        @if(!empty($resume->objective))
          <div class="cva-sec-title">{{ $L['objective'] }}</div>
          <div class="cva-objective">{{ $resume->objective }}</div>
        @endif

        @if(!empty($experiences))
          <div class="cva-sec-title">{{ $L['experience'] }}</div>
          @foreach($experiences as $exp)
            <div class="cva-item">
              <div class="cva-item-head">
                <div class="cva-item-title">{{ $exp['position'] ?? '' }}</div>
                @if(!empty($exp['period']))<div class="cva-item-period">{{ $exp['period'] }}</div>@endif
              </div>
              <div class="cva-item-sub">{{ $exp['company'] ?? '' }}</div>
              @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($projects))
          <div class="cva-sec-title">{{ $L['projects'] }}</div>
          @foreach($projects as $pr)
            <div class="cva-item">
              <div class="cva-item-head">
                <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
                @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
              </div>
              @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
              @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($activities))
          <div class="cva-sec-title">{{ $L['activities'] }}</div>
          @foreach($activities as $act)
            <div class="cva-item">
              <div class="cva-item-title">{{ $act['name'] ?? '' }}</div>
              @if(!empty($act['description']))<div class="cva-item-desc">{{ $act['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($references))
          <div class="cva-sec-title">{{ $L['references'] }}</div>
          @foreach($references as $ref)
            <div style="font-size:11.8px; margin-bottom:5px;">
              <strong>{{ $ref['name'] }}</strong>@if(!empty($ref['info'])) — {{ $ref['info'] }}@endif
            </div>
          @endforeach
        @endif
      </div>
    </div>

  @elseif($layout === 'header_split')
    {{-- LAYOUT 4: HEADER SPLIT / EDITORIAL --}}
    <div class="cva-split-top">
      <div style="flex:1;">
        <div class="cva-split-name">{{ $resume->fullname }}</div>
        <div class="cva-split-title">{{ $resume->candidate_title }}</div>
        <div class="cva-split-contact">
          @if($resume->email)<span><i class="fa fa-envelope me-1"></i>{{ $resume->email }}</span>@endif
          @if($resume->phone)<span><i class="fa fa-phone me-1"></i>{{ $resume->phone }}</span>@endif
          @if($resume->birthday)<span><i class="fa fa-calendar me-1"></i>{{ $resume->birthday }}</span>@endif
          @if($resume->gender)<span><i class="fa fa-user me-1"></i>{{ $resume->gender }}</span>@endif
          @if($resume->address)<span><i class="fa fa-map-marker me-1"></i>{{ $resume->address }}</span>@endif
          @if($resume->website)<span><i class="fa fa-globe me-1"></i>{{ $resume->website }}</span>@endif
        </div>
      </div>
      <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}" class="cva-split-avatar">
    </div>
    <div class="cva-split-body">
      <div>
        @if(!empty($resume->objective))
          <div class="cva-sec-title">{{ $L['objective'] }}</div>
          <div class="cva-objective">{{ $resume->objective }}</div>
        @endif

        @if(!empty($experiences))
          <div class="cva-sec-title">{{ $L['experience'] }}</div>
          @foreach($experiences as $exp)
            <div class="cva-item">
              <div class="cva-item-head">
                <div class="cva-item-title">{{ $exp['position'] ?? '' }}</div>
                @if(!empty($exp['period']))<div class="cva-item-period">{{ $exp['period'] }}</div>@endif
              </div>
              <div class="cva-item-sub">{{ $exp['company'] ?? '' }}</div>
              @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($projects))
          <div class="cva-sec-title">{{ $L['projects'] }}</div>
          @foreach($projects as $pr)
            <div class="cva-item">
              <div class="cva-item-head">
                <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
                @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
              </div>
              @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
              @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($activities))
          <div class="cva-sec-title">{{ $L['activities'] }}</div>
          @foreach($activities as $act)
            <div class="cva-item">
              <div class="cva-item-title">{{ $act['name'] ?? '' }}</div>
              @if(!empty($act['description']))<div class="cva-item-desc">{{ $act['description'] }}</div>@endif
            </div>
          @endforeach
        @endif
      </div>

      <div class="cva-split-side">
        @if(!empty($educations))
          <div class="cva-sec-title">{{ $L['education'] }}</div>
          @foreach($educations as $edu)
            <div class="cva-item">
              <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
              <div class="cva-item-sub">{{ $edu['major'] ?? '' }}</div>
              @if(!empty($edu['period']))<div class="cva-item-period">{{ $edu['period'] }}</div>@endif
              @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($skills))
          <div class="cva-sec-title">{{ $L['skills'] }}</div>
          @foreach($skills as $sk)
            @php $lvl = intval($sk['level'] ?? 80); @endphp
            <div style="margin-bottom:8px;">
              <div style="display:flex; justify-content:space-between; font-size:11.5px; margin-bottom:2px;">
                <span>{{ $sk['name'] ?? '' }}</span><span>{{ $lvl }}%</span>
              </div>
              <div style="height:4px; background:#e2e8f0; border-radius:2px;">
                <div style="height:100%; width:{{ $lvl }}%; background:var(--cv-theme); border-radius:2px;"></div>
              </div>
            </div>
          @endforeach
        @endif

        @if(!empty($languages))
          <div class="cva-sec-title">{{ $L['languages'] }}</div>
          @foreach($languages as $lg)
            <div style="font-size:11.8px; margin-bottom:5px; display:flex; justify-content:space-between;">
              <strong>{{ $lg['name'] }}</strong><span style="color:#64748b;">{{ $lg['level'] ?? '' }}</span>
            </div>
          @endforeach
        @endif

        @if(!empty($certs))
          <div class="cva-sec-title">{{ $L['certs'] }}</div>
          @foreach($certs as $cr)
            <div class="cva-item">
              <div style="font-weight:700;">{{ $cr['name'] ?? '' }}</div>
              <div style="font-size:11px; color:#64748b;">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' · ' . $cr['year'] : '' }}</div>
            </div>
          @endforeach
        @endif

        @if(!empty($hobby))
          <div class="cva-sec-title">{{ $L['hobby'] }}</div>
          <div class="cva-item-desc">{{ $hobby }}</div>
        @endif

        @if(!empty($references))
          <div class="cva-sec-title">{{ $L['references'] }}</div>
          @foreach($references as $ref)
            <div style="font-size:11.5px; margin-bottom:5px;">
              <strong>{{ $ref['name'] }}</strong>@if(!empty($ref['info']))<div style="color:#64748b;">{{ $ref['info'] }}</div>@endif
            </div>
          @endforeach
        @endif
      </div>
    </div>

  @elseif($layout === 'timeline_pro')
    {{-- LAYOUT 5: TIMELINE PRO (Executive / Architect) --}}
    <div class="cva-tl-header">
      <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}" class="cva-tl-avatar">
      <div style="flex:1;">
        <div class="cva-tl-name">{{ $resume->fullname }}</div>
        <div class="cva-tl-role">{{ $resume->candidate_title }}</div>
        <div class="cva-tl-contacts">
          @if($resume->email)<span><i class="fa fa-envelope"></i>{{ $resume->email }}</span>@endif
          @if($resume->phone)<span><i class="fa fa-phone"></i>{{ $resume->phone }}</span>@endif
          @if($resume->birthday)<span><i class="fa fa-calendar"></i>{{ $resume->birthday }}</span>@endif
          @if($resume->gender)<span><i class="fa fa-user"></i>{{ $resume->gender }}</span>@endif
          @if($resume->address)<span><i class="fa fa-map-marker"></i>{{ $resume->address }}</span>@endif
          @if($resume->website)<span><i class="fa fa-globe"></i>{{ $resume->website }}</span>@endif
        </div>
      </div>
    </div>
    <div class="cva-tl-body">
      <div class="cva-tl-main">
        @if(!empty($resume->objective))
          <div class="cva-sec-title">{{ $L['objective'] }}</div>
          <div class="cva-objective" style="border-left:3px solid var(--cv-accent); padding-left:12px; background:#f8fafc; padding-top:8px; padding-bottom:8px; border-radius:0 6px 6px 0;">{{ $resume->objective }}</div>
        @endif

        @if(!empty($experiences))
          <div class="cva-sec-title">{{ $L['experience'] }}</div>
          <div class="cva-tl-track">
            @foreach($experiences as $exp)
              <div class="cva-tl-node">
                <div class="cva-item-head">
                  <div class="cva-item-title">{{ $exp['position'] ?? '' }}</div>
                  @if(!empty($exp['period']))<div class="cva-item-period">{{ $exp['period'] }}</div>@endif
                </div>
                <div class="cva-item-sub">{{ $exp['company'] ?? '' }}</div>
                @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif

        @if(!empty($projects))
          <div class="cva-sec-title">{{ $L['projects'] }}</div>
          <div class="cva-tl-track">
            @foreach($projects as $pr)
              <div class="cva-tl-node">
                <div class="cva-item-head">
                  <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
                  @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
                </div>
                @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
                @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif

        @if(!empty($educations))
          <div class="cva-sec-title">{{ $L['education'] }}</div>
          <div class="cva-tl-track">
            @foreach($educations as $edu)
              <div class="cva-tl-node">
                <div class="cva-item-head">
                  <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
                  @if(!empty($edu['period']))<div class="cva-item-period">{{ $edu['period'] }}</div>@endif
                </div>
                <div class="cva-item-sub">{{ $edu['major'] ?? '' }}</div>
                @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif
      </div>

      <div class="cva-tl-side">
        @if(!empty($skills))
          <div class="cva-sec-title">{{ $L['skills'] }}</div>
          @foreach($skills as $sk)
            @php $lvl = intval($sk['level'] ?? 80); @endphp
            <div style="margin-bottom:8px;">
              <div style="display:flex; justify-content:space-between; font-size:11.5px; margin-bottom:2px;">
                <span style="font-weight:600;">{{ $sk['name'] ?? '' }}</span><span>{{ $lvl }}%</span>
              </div>
              <div style="height:5px; background:#e2e8f0; border-radius:3px;">
                <div style="height:100%; width:{{ $lvl }}%; background:var(--cv-theme); border-radius:3px;"></div>
              </div>
            </div>
          @endforeach
        @endif

        @if(!empty($languages))
          <div class="cva-sec-title">{{ $L['languages'] }}</div>
          @foreach($languages as $lg)
            <div style="font-size:11.8px; margin-bottom:5px; display:flex; justify-content:space-between;">
              <strong>{{ $lg['name'] }}</strong><span style="color:#64748b;">{{ $lg['level'] ?? '' }}</span>
            </div>
          @endforeach
        @endif

        @if(!empty($certs))
          <div class="cva-sec-title">{{ $L['certs'] }}</div>
          @foreach($certs as $cr)
            <div class="cva-item">
              <div style="font-weight:700; font-size:12px;">{{ $cr['name'] ?? '' }}</div>
              <div style="font-size:11px; color:#64748b;">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' · ' . $cr['year'] : '' }}</div>
            </div>
          @endforeach
        @endif

        @if(!empty($activities))
          <div class="cva-sec-title">{{ $L['activities'] }}</div>
          @foreach($activities as $act)
            <div class="cva-item">
              <div style="font-weight:700; font-size:11.8px;">{{ $act['name'] ?? '' }}</div>
              @if(!empty($act['description']))<div class="cva-item-desc">{{ $act['description'] }}</div>@endif
            </div>
          @endforeach
        @endif

        @if(!empty($hobby))
          <div class="cva-sec-title">{{ $L['hobby'] }}</div>
          <div class="cva-item-desc">{{ $hobby }}</div>
        @endif

        @if(!empty($references))
          <div class="cva-sec-title">{{ $L['references'] }}</div>
          @foreach($references as $ref)
            <div style="font-size:11.5px; margin-bottom:5px;">
              <strong>{{ $ref['name'] }}</strong>@if(!empty($ref['info']))<div style="color:#64748b;">{{ $ref['info'] }}</div>@endif
            </div>
          @endforeach
        @endif
      </div>
    </div>

  @elseif($layout === 'tech_modern')
    {{-- LAYOUT 6: TECH MODERN (IT / Developer / Data) --}}
    <div class="cva-tech-header">
      <div style="flex:1;">
        <div class="cva-tech-name">{{ $resume->fullname }}</div>
        <div class="cva-tech-role">&lt;{{ $resume->candidate_title ?: 'Software Engineer' }} /&gt;</div>
        <div class="cva-tech-contacts">
          @if($resume->email)<span><i class="fa fa-envelope"></i>{{ $resume->email }}</span>@endif
          @if($resume->phone)<span><i class="fa fa-phone"></i>{{ $resume->phone }}</span>@endif
          @if($resume->website)<span><i class="fa fa-github"></i>{{ $resume->website }}</span>@endif
          @if($resume->address)<span><i class="fa fa-map-marker"></i>{{ $resume->address }}</span>@endif
          @if($resume->birthday)<span><i class="fa fa-calendar"></i>{{ $resume->birthday }}</span>@endif
        </div>
      </div>
      <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}" class="cva-tech-avatar">
    </div>

    <div class="cva-tech-body">
      @if(!empty($resume->objective))
        <div class="cva-sec-title">{{ $L['objective'] }}</div>
        <div class="cva-objective">{{ $resume->objective }}</div>
      @endif

      @if(!empty($skills))
        <div class="cva-sec-title">{{ $L['skills'] }}</div>
        <div class="cva-tech-chips">
          @foreach($skills as $sk)
            <span class="cva-tech-chip">{{ $sk['name'] ?? '' }} <span style="color:#64748b; font-weight:500;">· {{ intval($sk['level'] ?? 80) }}%</span></span>
          @endforeach
        </div>
      @endif

      @if(!empty($experiences))
        <div class="cva-sec-title">{{ $L['experience'] }}</div>
        @foreach($experiences as $exp)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $exp['position'] ?? '' }} — <span style="color:var(--cv-theme);">{{ $exp['company'] ?? '' }}</span></div>
              @if(!empty($exp['period']))<div class="cva-item-period">{{ $exp['period'] }}</div>@endif
            </div>
            @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($projects))
        <div class="cva-sec-title">{{ $L['projects'] }}</div>
        <div class="cva-tech-grid2">
          @foreach($projects as $pr)
            <div class="cva-tech-proj-card">
              <div class="cva-item-head">
                <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
                @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
              </div>
              @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
              @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
            </div>
          @endforeach
        </div>
      @endif

      <div class="cva-tech-grid2" style="margin-top:4px;">
        <div>
          @if(!empty($educations))
            <div class="cva-sec-title">{{ $L['education'] }}</div>
            @foreach($educations as $edu)
              <div class="cva-item">
                <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
                <div class="cva-item-sub">{{ $edu['major'] ?? '' }} {{ !empty($edu['period']) ? '· ' . $edu['period'] : '' }}</div>
                @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
              </div>
            @endforeach
          @endif
        </div>
        <div>
          @if(!empty($certs))
            <div class="cva-sec-title">{{ $L['certs'] }}</div>
            @foreach($certs as $cr)
              <div class="cva-item">
                <div style="font-weight:700;">{{ $cr['name'] ?? '' }}</div>
                <div style="font-size:11px; color:#64748b;">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' · ' . $cr['year'] : '' }}</div>
              </div>
            @endforeach
          @endif
          @if(!empty($languages))
            <div class="cva-sec-title">{{ $L['languages'] }}</div>
            <div class="cva-tech-chips">
              @foreach($languages as $lg)
                <span class="cva-tech-chip">{{ $lg['name'] }}{{ !empty($lg['level']) ? ' (' . $lg['level'] . ')' : '' }}</span>
              @endforeach
            </div>
          @endif
        </div>
      </div>
    </div>

  @elseif($layout === 'pastel_card')
    {{-- LAYOUT 7: PASTEL CARD (Fresh Graduate / Sakura Creative) --}}
    <div class="cva-pcard cva-pcard-hero">
      <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}" class="cva-pcard-avatar">
      <div style="flex:1;">
        <div class="cva-name" style="margin-bottom:2px;">{{ $resume->fullname }}</div>
        <div class="cva-jobtitle" style="margin-bottom:8px;">{{ $resume->candidate_title }}</div>
        <div style="display:flex; flex-wrap:wrap; gap:5px 12px; font-size:11.5px; color:#475569;">
          @if($resume->email)<span><i class="fa fa-envelope me-1" style="color:var(--cv-theme)"></i>{{ $resume->email }}</span>@endif
          @if($resume->phone)<span><i class="fa fa-phone me-1" style="color:var(--cv-theme)"></i>{{ $resume->phone }}</span>@endif
          @if($resume->birthday)<span><i class="fa fa-calendar me-1" style="color:var(--cv-theme)"></i>{{ $resume->birthday }}</span>@endif
          @if($resume->address)<span><i class="fa fa-map-marker me-1" style="color:var(--cv-theme)"></i>{{ $resume->address }}</span>@endif
          @if($resume->website)<span><i class="fa fa-globe me-1" style="color:var(--cv-theme)"></i>{{ $resume->website }}</span>@endif
        </div>
      </div>
    </div>

    @if(!empty($resume->objective))
      <div class="cva-pcard">
        <div class="cva-sec-title" style="margin-top:0;">{{ $L['objective'] }}</div>
        <div class="cva-objective" style="margin-bottom:0;">{{ $resume->objective }}</div>
      </div>
    @endif

    <div class="cva-pcard-grid">
      <div class="cva-pcard-col">
        @if(!empty($educations))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['education'] }}</div>
            @foreach($educations as $edu)
              <div class="cva-item">
                <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
                <div class="cva-item-sub">{{ $edu['major'] ?? '' }}</div>
                @if(!empty($edu['period']))<div class="cva-item-period">{{ $edu['period'] }}</div>@endif
                @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif

        @if(!empty($skills))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['skills'] }}</div>
            <div>
              @foreach($skills as $sk)
                <span class="cva-pill-tag">{{ $sk['name'] ?? '' }} · {{ intval($sk['level'] ?? 80) }}%</span>
              @endforeach
            </div>
          </div>
        @endif

        @if(!empty($languages) || !empty($certs))
          <div class="cva-pcard">
            @if(!empty($languages))
              <div class="cva-sec-title" style="margin-top:0;">{{ $L['languages'] }}</div>
              @foreach($languages as $lg)
                <div style="font-size:11.8px; margin-bottom:4px;"><strong>{{ $lg['name'] }}</strong> {{ !empty($lg['level']) ? '— ' . $lg['level'] : '' }}</div>
              @endforeach
            @endif
            @if(!empty($certs))
              <div class="cva-sec-title">{{ $L['certs'] }}</div>
              @foreach($certs as $cr)
                <div class="cva-item">
                  <div style="font-weight:700;">{{ $cr['name'] ?? '' }}</div>
                  <div style="font-size:11px; color:#64748b;">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' · ' . $cr['year'] : '' }}</div>
                </div>
              @endforeach
            @endif
          </div>
        @endif

        @if(!empty($hobby))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['hobby'] }}</div>
            <div class="cva-item-desc">{{ $hobby }}</div>
          </div>
        @endif
      </div>

      <div class="cva-pcard-col">
        @if(!empty($experiences))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['experience'] }}</div>
            @foreach($experiences as $exp)
              <div class="cva-item">
                <div class="cva-item-head">
                  <div class="cva-item-title">{{ $exp['position'] ?? '' }}</div>
                  @if(!empty($exp['period']))<div class="cva-item-period">{{ $exp['period'] }}</div>@endif
                </div>
                <div class="cva-item-sub">{{ $exp['company'] ?? '' }}</div>
                @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif

        @if(!empty($projects))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['projects'] }}</div>
            @foreach($projects as $pr)
              <div class="cva-item">
                <div class="cva-item-head">
                  <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
                  @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
                </div>
                @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
                @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif

        @if(!empty($activities))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['activities'] }}</div>
            @foreach($activities as $act)
              <div class="cva-item">
                <div class="cva-item-title">{{ $act['name'] ?? '' }}</div>
                @if(!empty($act['description']))<div class="cva-item-desc">{{ $act['description'] }}</div>@endif
              </div>
            @endforeach
          </div>
        @endif

        @if(!empty($references))
          <div class="cva-pcard">
            <div class="cva-sec-title" style="margin-top:0;">{{ $L['references'] }}</div>
            @foreach($references as $ref)
              <div style="font-size:11.8px; margin-bottom:4px;"><strong>{{ $ref['name'] }}</strong> {{ !empty($ref['info']) ? '— ' . $ref['info'] : '' }}</div>
            @endforeach
          </div>
        @endif
      </div>
    </div>

  @else
    {{-- LAYOUT 8: SINGLE COLUMN / ATS STANDARD & MINIMALIST --}}
    @php $isPureAts = ($tplKey === 'ats_standard'); @endphp
    <div class="cva-single-top" style="{{ $isPureAts ? 'text-align:center; border-bottom:2px solid #111827;' : 'display:flex; justify-content:space-between; align-items:center; gap:18px;' }}">
      <div>
        <div class="cva-single-name" style="{{ $isPureAts ? 'color:#111827;' : 'color:var(--cv-theme);' }}">{{ $resume->fullname }}</div>
        <div class="cva-single-title" style="{{ $isPureAts ? 'color:#374151;' : '' }}">{{ $resume->candidate_title }}</div>
        <div class="cva-single-contact" style="{{ $isPureAts ? 'justify-content:center;' : '' }}">
          @if($resume->email)<span>{{ $resume->email }}</span>@endif
          @if($resume->phone)<span>• {{ $resume->phone }}</span>@endif
          @if($resume->address)<span>• {{ $resume->address }}</span>@endif
          @if($resume->birthday)<span>• {{ $resume->birthday }}</span>@endif
          @if($resume->website)<span>• {{ $resume->website }}</span>@endif
        </div>
      </div>
      @if(!$isPureAts)
        <img src="{{ $avatarSrc }}" alt="{{ $resume->fullname }}" style="width:76px; height:76px; border-radius:50%; object-fit:cover; border:2.5px solid var(--cv-theme); flex-shrink:0;">
      @endif
    </div>

    <div class="cva-single-body">
      @if(!empty($resume->objective))
        <div class="cva-single-sec-title">{{ $L['objective'] }}</div>
        <div class="cva-objective">{{ $resume->objective }}</div>
      @endif

      @if(!empty($experiences))
        <div class="cva-single-sec-title">{{ $L['experience'] }}</div>
        @foreach($experiences as $exp)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $exp['position'] ?? '' }}</div>
              @if(!empty($exp['period']))<div class="cva-item-period">{{ $exp['period'] }}</div>@endif
            </div>
            <div class="cva-item-sub">{{ $exp['company'] ?? '' }}</div>
            @if(!empty($exp['description']))<div class="cva-item-desc">{{ $exp['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($projects))
        <div class="cva-single-sec-title">{{ $L['projects'] }}</div>
        @foreach($projects as $pr)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $pr['name'] ?? '' }}</div>
              @if(!empty($pr['period']))<div class="cva-item-period">{{ $pr['period'] }}</div>@endif
            </div>
            @if(!empty($pr['role']))<div class="cva-item-sub">{{ $pr['role'] }}</div>@endif
            @if(!empty($pr['description']))<div class="cva-item-desc">{{ $pr['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($educations))
        <div class="cva-single-sec-title">{{ $L['education'] }}</div>
        @foreach($educations as $edu)
          <div class="cva-item">
            <div class="cva-item-head">
              <div class="cva-item-title">{{ $edu['school'] ?? '' }}</div>
              @if(!empty($edu['period']))<div class="cva-item-period">{{ $edu['period'] }}</div>@endif
            </div>
            <div class="cva-item-sub">{{ $edu['major'] ?? '' }}</div>
            @if(!empty($edu['description']))<div class="cva-item-desc">{{ $edu['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($skills))
        <div class="cva-single-sec-title">{{ $L['skills'] }}</div>
        <div style="display:flex; flex-wrap:wrap; gap:6px; margin-bottom:6px;">
          @foreach($skills as $sk)
            <span style="background:#f8fafc; border:1px solid #cbd5e1; padding:3px 10px; border-radius:4px; font-size:11.5px; font-weight:600;">
              {{ $sk['name'] ?? '' }} ({{ intval($sk['level'] ?? 80) }}%)
            </span>
          @endforeach
        </div>
      @endif

      @if(!empty($languages))
        <div class="cva-single-sec-title">{{ $L['languages'] }}</div>
        <div style="display:flex; flex-wrap:wrap; gap:12px; font-size:11.8px; margin-bottom:6px;">
          @foreach($languages as $lg)
            <span><strong>{{ $lg['name'] }}</strong>{{ !empty($lg['level']) ? ': ' . $lg['level'] : '' }}</span>
          @endforeach
        </div>
      @endif

      @if(!empty($certs))
        <div class="cva-single-sec-title">{{ $L['certs'] }}</div>
        @foreach($certs as $cr)
          <div class="cva-item">
            <strong>{{ $cr['name'] ?? '' }}</strong> — <span style="color:#64748b;">{{ $cr['organization'] ?? '' }}{{ !empty($cr['year']) ? ' (' . $cr['year'] . ')' : '' }}</span>
          </div>
        @endforeach
      @endif

      @if(!empty($activities))
        <div class="cva-single-sec-title">{{ $L['activities'] }}</div>
        @foreach($activities as $act)
          <div class="cva-item">
            <div class="cva-item-title">{{ $act['name'] ?? '' }}</div>
            @if(!empty($act['description']))<div class="cva-item-desc">{{ $act['description'] }}</div>@endif
          </div>
        @endforeach
      @endif

      @if(!empty($hobby))
        <div class="cva-single-sec-title">{{ $L['hobby'] }}</div>
        <div class="cva-item-desc">{{ $hobby }}</div>
      @endif

      @if(!empty($references))
        <div class="cva-single-sec-title">{{ $L['references'] }}</div>
        @foreach($references as $ref)
          <div style="font-size:11.8px; margin-bottom:4px;"><strong>{{ $ref['name'] }}</strong> {{ !empty($ref['info']) ? '— ' . $ref['info'] : '' }}</div>
        @endforeach
      @endif
    </div>
  @endif

  @if($showQr)
    <div class="cva-qr-box" style="position:absolute; bottom:16px; right:18px; background:rgba(255,255,255,0.96); border:1px solid #e2e8f0; border-radius:10px; padding:6px 8px; display:flex; align-items:center; gap:7px; box-shadow:0 2px 8px rgba(15,23,42,0.08); z-index:5;">
      <img src="{{ $qrImgUrl }}" alt="QR CV Online" style="width:52px; height:52px; display:block; border-radius:4px;">
      <div style="font-size:9.5px; line-height:1.35; color:#475569; max-width:74px;">
        <div style="font-weight:800; color:#0f172a; font-size:10px;">TopWork CV</div>
        <div>{{ $cvLang === 'en' ? 'Scan to view online profile' : 'Quét QR xem hồ sơ Online' }}</div>
      </div>
    </div>
  @endif

</div>
