@extends('layouts.web')
@section('title', 'Order Thesis Writing Services UAE - Fast & Quality Service')
@section('description', 'Order Thesis Writing Services UAE at affordable prices. Get professional help now. Contact info@thesiswritingservices.ae or call +971 52 250 5702.')
@section('canonical', config('app.url') . Request::path())
@section('content')
<style>
    .sticky-box{
        position: -webkit-sticky;
        position: sticky;
        top: 100px;
    }
    .order-inner .summary-box {
        border-radius: 7px;
        box-shadow: 0 3px 6px 3px rgb(185 183 183 / 28%);
        padding: 10px;
        position: relative;
    }
    .m-t-20 {
        margin-top: 20px !important;
    }
     .btn:focus-visible {
            color: #ffffff;
            border-color: #192E49;
        }
        button:disabled {
        background-color: #2c6861 !important;
        cursor: not-allowed !important;
        pointer-events: auto !important;
         opacity: 1.6 !important;
         box-shadow: 2px 3px 5px 1px #1f1f1f;
    }

</style>

    <section class="order-inner">
        <div id="orderForm">
            <form action="{{ route('order.store')}}" method="post" id="order-form" enctype="multipart/form-data">
                @csrf
                <div class="container-fluid lg:px-20 px-10">
                    <div class="row m-t-50 gx-5">
                        <div class="col-12 col-sm-12 col-md-7 col-lg-8 col-xl-8 py-5"><span class="h2">Place Your <span
                                    class="highlight-green">Order</span></span>
                            <hr class="hr-line custom-hr">
                            <p class="m-t-10 fw-normal">Submit your brief to the experts - they are very excited to help you!</p>
                            <div class="row">
                                <div class="col-12">
                                    <div class="py-3">
                                        <label class="form-label">Select Academic Level:</label>
                                        <div class="btn-group d-flex" role="group" aria-label="Academic Level">
                                            @foreach($academic_levels as $academic)
                                                <input type="radio" autocomplete="off" class="btn-check summary get-fare" get-id="{{ $academic->id }}" id="academic-level-{{ $academic->id }}"
                                                    name="academic" get-data="academic" value="{{ $academic->name }}" {{ old('academic') == $academic->name ? 'checked' : '' }}>
                                                <label class="label btn btn-outline-primary" for="academic-level-{{ $academic->id }}">{{ $academic->name }}</label>
                                            @endforeach
                                        </div>
                                        @error('academic')
                                            <div class="text-red-500">{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="topic" class="form-label">Paper Topic:</label>
                                <input type="text" name="paper_topic" id="topic" class="summary border border-secondary form-control"
                                    placeholder="Write Your Topic" required="" get-data="topic" value="{{ old('paper_topic', '') }}">
                                @error('paper_topic')
                                    <div class="text-red-500">{{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <label for="type_of_paper" class="form-label">Select Type Of Paper:</label>
                                    <select name="type_of_paper" id="typeOfPaper" get-data="type-of-paper" class="summary form-select form-control border border-secondary" required="">
                                        <option value="Admission Essays" {{ old('type_of_paper') == 'Admission Essays' ? 'selected' : '' }}>Admission Essays</option>
                                        <option value="Admission Services - Editing" {{ old('type_of_paper') == 'Admission Services - Editing' ? 'selected' : '' }}>Admission Services - Editing</option>
                                        <option value="Analytical Essay" {{ old('type_of_paper') == 'Analytical Essay' ? 'selected' : '' }}>Analytical Essay</option>
                                        <option value="Annotated Bibliography" {{ old('type_of_paper') == 'Annotated Bibliography' ? 'selected' : '' }}>Annotated Bibliography</option>
                                        <option value="Argumentative Essay" {{ old('type_of_paper') == 'Argumentative Essay' ? 'selected' : '' }}>Argumentative Essay</option>
                                        <option value="Article" {{ old('type_of_paper') == 'Article' ? 'selected' : '' }}>Article</option>
                                        <option value="Article Critique" {{ old('type_of_paper') == 'Article Critique' ? 'selected' : '' }}>Article Critique</option>
                                        <option value="Assignment" {{ old('type_of_paper') == 'Assignment' ? 'selected' : '' }}>Assignment</option>
                                        <option value="Biography" {{ old('type_of_paper') == 'Biography' ? 'selected' : '' }}>Biography</option>
                                        <option value="Book Report" {{ old('type_of_paper') == 'Book Report' ? 'selected' : '' }}>Book Report</option>
                                        <option value="Book Review" {{ old('type_of_paper') == 'Book Review' ? 'selected' : '' }}>Book Review</option>
                                        <option value="Brief Overview" {{ old('type_of_paper') == 'Brief Overview' ? 'selected' : '' }}>Brief Overview</option>
                                        <option value="Business Plan" {{ old('type_of_paper') == 'Business Plan' ? 'selected' : '' }}>Business Plan</option>
                                        <option value="Capstone Project" {{ old('type_of_paper') == 'Capstone Project' ? 'selected' : '' }}>Capstone Project</option>
                                        <option value="Case Study" {{ old('type_of_paper') == 'Case Study' ? 'selected' : '' }}>Case Study</option>
                                        <option value="Contrast Essay" {{ old('type_of_paper') == 'Contrast Essay' ? 'selected' : '' }}>Contrast Essay</option>
                                        <option value="Course Work" {{ old('type_of_paper') == 'Course Work' ? 'selected' : '' }}>Course Work</option>
                                        <option value="Coursework" {{ old('type_of_paper') == 'Coursework' ? 'selected' : '' }}>Coursework</option>
                                        <option value="Cover Letter" {{ old('type_of_paper') == 'Cover Letter' ? 'selected' : '' }}>Cover Letter</option>
                                        <option value="Critical Analysis" {{ old('type_of_paper') == 'Critical Analysis' ? 'selected' : '' }}>Critical Analysis</option>
                                        <option value="Dissertation" {{ old('type_of_paper') == 'Dissertation' ? 'selected' : '' }}>Dissertation</option>
                                        <option value="Dissertation Chapter" {{ old('type_of_paper') == 'Dissertation Chapter' ? 'selected' : '' }}>Dissertation Chapter</option>
                                        <option value="Dissertation Chapter - Abstract" {{ old('type_of_paper') == 'Dissertation Chapter - Abstract' ? 'selected' : '' }}>Dissertation Chapter - Abstract</option>
                                        <option value="Chapter - Discussion" {{ old('type_of_paper') == 'Chapter - Discussion' ? 'selected' : '' }}>Chapter - Discussion</option>
                                        <option value="Dissertation Chapter - Introduction Chapter" {{ old('type_of_paper') == 'Dissertation Chapter - Introduction Chapter' ? 'selected' : '' }}>Dissertation Chapter - Introduction Chapter</option>
                                        <option value="Dissertation Chapter - Literature Review" {{ old('type_of_paper') == 'Dissertation Chapter - Literature Review' ? 'selected' : '' }}>Dissertation Chapter - Literature Review</option>
                                        <option value="Dissertation Chapter - Result" {{ old('type_of_paper') == 'Dissertation Chapter - Result' ? 'selected' : '' }}>Dissertation Chapter - Result</option>
                                        <option value="Dissertation Chapter - Methodology" {{ old('type_of_paper') == 'Dissertation Chapter - Methodology' ? 'selected' : '' }}>Dissertation Chapter - Methodology</option>
                                        <option value="Dissertation/Thesis Proposal" {{ old('type_of_paper') == 'Dissertation/Thesis Proposal' ? 'selected' : '' }}>Dissertation/Thesis Proposal</option>
                                        <option value="EBooks" {{ old('type_of_paper') == 'EBooks' ? 'selected' : '' }}>EBooks</option>
                                        <option value="Editing" {{ old('type_of_paper') == 'Editing' ? 'selected' : '' }}>Editing</option>
                                        <option value="Essay" {{ old('type_of_paper') == 'Essay' ? 'selected' : '' }}>Essay</option>
                                        <option value="Exposition Writing" {{ old('type_of_paper') == 'Exposition Writing' ? 'selected' : '' }}>Exposition Writing</option>
                                        <option value="Formatting" {{ old('type_of_paper') == 'Formatting' ? 'selected' : '' }}>Formatting</option>
                                        <option value="Lab Report" {{ old('type_of_paper') == 'Lab Report' ? 'selected' : '' }}>Lab Report</option>
                                        <option value="Letter of Recommendation" {{ old('type_of_paper') == 'Letter of Recommendation' ? 'selected' : '' }}>Letter of Recommendation</option>
                                        <option value="Literature Review" {{ old('type_of_paper') == 'Literature Review' ? 'selected' : '' }}>Literature Review</option>
                                        <option value="Math Problem" {{ old('type_of_paper') == 'Math Problem' ? 'selected' : '' }}>Math Problem</option>
                                        <option value="Movie Review" {{ old('type_of_paper') == 'Movie Review' ? 'selected' : '' }}>Movie Review</option>
                                        <option value="Multiple Choice Questions ( Non Time Framed )" {{ old('type_of_paper') == 'Multiple Choice Questions ( Non Time Framed )' ? 'selected' : '' }}>Multiple Choice Questions ( Non Time Framed )</option>
                                        <option value="Multiple Choice Questions ( Time Framed )" {{ old('type_of_paper') == 'Multiple Choice Questions ( Time Framed )' ? 'selected' : '' }}>Multiple Choice Questions ( Time Framed )</option>
                                        <option value="News Release" {{ old('type_of_paper') == 'News Release' ? 'selected' : '' }}>News Release</option>
                                        <option value="Paraphrasing" {{ old('type_of_paper') == 'Paraphrasing' ? 'selected' : '' }}>Paraphrasing</option>
                                        <option value="Personal Statement" {{ old('type_of_paper') == 'Personal Statement' ? 'selected' : '' }}>Personal Statement</option>
                                        <option value="Power Point Presentation ( With Speaker Notes )" {{ old('type_of_paper') == 'Power Point Presentation ( With Speaker Notes )' ? 'selected' : '' }}>Power Point Presentation ( With Speaker Notes )</option>
                                        <option value="Power Point Presentation ( Without Speaker Notes )" {{ old('type_of_paper') == 'Power Point Presentation ( Without Speaker Notes )' ? 'selected' : '' }}>Power Point Presentation ( Without Speaker Notes )</option>
                                        <option value="PowerPoint Presentation" {{ old('type_of_paper') == 'PowerPoint Presentation' ? 'selected' : '' }}>PowerPoint Presentation</option>
                                        <option value="Press Release" {{ old('type_of_paper') == 'Press Release' ? 'selected' : '' }}>Press Release</option>
                                        <option value="Project" {{ old('type_of_paper') == 'Project' ? 'selected' : '' }}>Project</option>
                                        <option value="Proofreading" {{ old('type_of_paper') == 'Proofreading' ? 'selected' : '' }}>Proofreading</option>
                                        <option value="Quiz" {{ old('type_of_paper') == 'Quiz' ? 'selected' : '' }}>Quiz</option>
                                        <option value="Reaction Paper" {{ old('type_of_paper') == 'Reaction Paper' ? 'selected' : '' }}>Reaction Paper</option>
                                        <option value="Reflection Paper" {{ old('type_of_paper') == 'Reflection Paper' ? 'selected' : '' }}>Reflection Paper</option>
                                        <option value="Reflective Essay" {{ old('type_of_paper') == 'Reflective Essay' ? 'selected' : '' }}>Reflective Essay</option>
                                        <option value="Reflective Writing" {{ old('type_of_paper') == 'Reflective Writing' ? 'selected' : '' }}>Reflective Writing</option>
                                        <option value="Report" {{ old('type_of_paper') == 'Report' ? 'selected' : '' }} >Report</option>
                                        <option value="Research Essay" {{ old('type_of_paper') == 'Research Essay' ? 'selected' : '' }} >Research Essay</option>
                                        <option value="Research Paper" {{ old('type_of_paper') == 'Research Paper' ? 'selected' : '' }} >Research Paper</option>
                                        <option value="Research Proposal" {{ old('type_of_paper') == 'Research Proposal' ? 'selected' : '' }}>Research Proposal</option>
                                        <option value="Response Essay" {{ old('type_of_paper') == 'Response Essay' ? 'selected' : '' }}>Response Essay</option>
                                        <option value="Response Paper" {{ old('type_of_paper') == 'Response Paper' ? 'selected' : '' }}>Response Paper</option>
                                        <option value="Resume" {{ old('type_of_paper') == 'Resume' ? 'selected' : '' }}>Resume</option>
                                        <option value="Rewriting" {{ old('type_of_paper') == 'Rewriting' ? 'selected' : '' }}>Rewriting</option>
                                        <option value="Scholarship Essay" {{ old('type_of_paper') == 'Scholarship Essay' ? 'selected' : '' }}>Scholarship Essay</option>
                                        <option value="Speech/Presentation" {{ old('type_of_paper') == 'Speech/Presentation' ? 'selected' : '' }}>Speech/Presentation</option>
                                        <option value="Statement of Purpose" {{ old('type_of_paper') == 'Statement of Purpose' ? 'selected' : '' }}>Statement of Purpose</option>
                                        <option value="Term Paper" {{ old('type_of_paper') == 'Term Paper' ? 'selected' : '' }} >Term Paper</option>
                                        <option value="Thesis" {{ old('type_of_paper') == 'Thesis' ? 'selected' : '' }}>Thesis</option>
                                    </select>
                                    @error('type_of_paper')
                                        <div class="text-red-500">{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-12 col-lg-6 lg:mt-0 mt-3">
                                    <label for="subject" class=" form-label">Select Subject:</label>
                                    <select name="subject" id="subject" get-data="subject"
                                        class="summary border border-secondary form-select form-control" required="">
                                        <option value="Accounting" {{ old('subject') == 'Accounting' ? 'selected' : '' }}>Accounting</option>
                                        <option value="Administration" {{ old('subject') == 'Administration' ? 'selected' : '' }}>Administration</option>
                                        <option value="Anthropology" {{ old('subject') == 'Anthropology' ? 'selected' : '' }}>Anthropology</option>
                                        <option value="Application Letters" {{ old('subject') == 'Application Letters' ? 'selected' : '' }}>Application Letters</option>
                                        <option value="Art and Architecture" {{ old('subject') == 'Art and Architecture' ? 'selected' : '' }}>Art and Architecture</option>
                                        <option value="Biology" {{ old('subject') == 'Biology' ? 'selected' : '' }}>Biology</option>
                                        <option value="Business" {{ old('subject') == 'Business' ? 'selected' : '' }}>Business</option>
                                        <option value="Chemistry" {{ old('subject') == 'Chemistry' ? 'selected' : '' }}>Chemistry</option>
                                        <option value="Child Care" {{ old('subject') == 'Child Care' ? 'selected' : '' }}>Child Care</option>
                                        <option value="Classic English Literature" {{ old('subject') == 'Classic English Literature' ? 'selected' : '' }}>Classic English Literature</option>
                                        <option value="Communications" {{ old('subject') == 'Communications' ? 'selected' : '' }}>Communications</option>
                                        <option value="Computer Science" {{ old('subject') == 'Computer Science' ? 'selected' : '' }}>Computer Science</option>
                                        <option value="Database Management" {{ old('subject') == 'Database Management' ? 'selected' : '' }}>Database Management</option>
                                        <option value="Economics" {{ old('subject') == 'Economics' ? 'selected' : '' }}>Economics</option>
                                        <option value="Education" {{ old('subject') == 'Education' ? 'selected' : '' }}>Education</option>
                                        <option value="Electronics" {{ old('subject') == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                                        <option value="Engineering" {{ old('subject') == 'Engineering' ? 'selected' : '' }}>Engineering</option>
                                        <option value="Family and Consumer Science" {{ old('subject') == 'Family and Consumer Science' ? 'selected' : '' }}>Family and Consumer Science</option>
                                        <option value="Film and Theatre Studies" {{ old('subject') == 'Film and Theatre Studies' ? 'selected' : '' }}>Film and Theatre Studies</option>
                                        <option value="Finance" {{ old('subject') == 'Finance' ? 'selected' : '' }}>Finance</option>
                                        <option value="Geography" {{ old('subject') == 'Geography' ? 'selected' : '' }}>Geography</option>
                                        <option value="Government and Politics" {{ old('subject') == 'Government and Politics' ? 'selected' : '' }}>Government and Politics</option>
                                        <option value="History" {{ old('subject') == 'History' ? 'selected' : '' }}>History</option>
                                        <option value="Hospitality" {{ old('subject') == 'Hospitality' ? 'selected' : '' }}>Hospitality</option>
                                        <option value="Human Resource" {{ old('subject') == 'Human Resource' ? 'selected' : '' }}>Human Resource</option>
                                        <option value="Law" {{ old('subject') == 'Law' ? 'selected' : '' }}>Law</option>
                                        <option value="Management" {{ old('subject') == 'Management' ? 'selected' : '' }}>Management</option>
                                        <option value="Marketing" {{ old('subject') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
                                        <option value="Mathematics" {{ old('subject') == 'Mathematics' ? 'selected' : '' }}>Mathematics</option>
                                        <option value="Matlab" {{ old('subject') == 'Matlab' ? 'selected' : '' }}>Matlab</option>
                                        <option value="Mechanical" {{ old('subject') == 'Mechanical' ? 'selected' : '' }}>Mechanical</option>
                                        <option value="Media Studies" {{ old('subject') == 'Media Studies' ? 'selected' : '' }}>Media Studies</option>
                                        <option value="Medical and Nursing" {{ old('subject') == 'Medical and Nursing' ? 'selected' : '' }}>Medical and Nursing</option>
                                        <option value="Music" {{ old('subject') == 'Music' ? 'selected' : '' }}>Music</option>
                                        <option value="Natural" {{ old('subject') == 'Natural' ? 'selected' : '' }}>Natural</option>
                                        <option value="Other" {{ old('subject') == 'Other' ? 'selected' : '' }}>Other</option>
                                        <option value="Philosophy" {{ old('subject') == 'Philosophy' ? 'selected' : '' }}>Philosophy</option>
                                        <option value="Physics" {{ old('subject') == 'Physics' ? 'selected' : '' }}>Physics</option>
                                        <option value="Programming Language" {{ old('subject') == 'Programming Language' ? 'selected' : '' }}>Programming Language</option>
                                        <option value="Project Management" {{ old('subject') == 'Project Management' ? 'selected' : '' }}>Project Management</option>
                                        <option value="Psychology" {{ old('subject') == 'Psychology' ? 'selected' : '' }}>Psychology</option>
                                        <option value="Public Relations" {{ old('subject') == 'Public Relations' ? 'selected' : '' }}>Public Relations</option>
                                        <option value="Real Estate" {{ old('subject') == 'Real Estate' ? 'selected' : '' }}>Real Estate</option>
                                        <option value="Recruitment" {{ old('subject') == 'Recruitment' ? 'selected' : '' }}>Recruitment</option>
                                        <option value="Religion" {{ old('subject') == 'Religion' ? 'selected' : '' }}>Religion</option>
                                        <option value="Science" {{ old('subject') == 'Science' ? 'selected' : '' }}>Science</option>
                                        <option value="Social Science" {{ old('subject') == 'Social Science' ? 'selected' : '' }}>Social Science</option>
                                        <option value="Sociology" {{ old('subject') == 'Sociology' ? 'selected' : '' }}>Sociology</option>
                                        <option value="Sport Science" {{ old('subject') == 'Sport Science' ? 'selected' : '' }}>Sport Science</option>
                                        <option value="Statistics" {{ old('subject') == 'Statistics' ? 'selected' : '' }}>Statistics</option>
                                        <option value="Strategy and Planning" {{ old('subject') == 'Strategy and Planning' ? 'selected' : '' }}>Strategy and Planning</option>
                                        <option value="Theatre" {{ old('subject') == 'Theatre' ? 'selected' : '' }}>Theatre</option>
                                        <option value="Tourism" {{ old('subject') == 'Tourism' ? 'selected' : '' }}>Tourism</option>
                                        <option value="World Literature" {{ old('subject') == 'World Literature' ? 'selected' : '' }}>World Literature</option>
                                        <option value="Zoology" {{ old('subject') == 'Zoology' ? 'selected' : '' }}>Zoology</option>
                                    </select>

                                </div>
                            </div>
                            <div class="py-3">
                                <label class="form-label">Select Reference Style:</label>
                                <div class="btn-group lg:flex block" role="group" aria-label="Reference Style">
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-128"
                                        name="reference_style" value="APA" get-data="reference-style"
                                        {{ old('reference_style') == 'APA' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-128">APA</label>
                                
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-129"
                                        name="reference_style" value="Chicago" get-data="reference-style"
                                        {{ old('reference_style') == 'Chicago' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-129">Chicago</label>
                                
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-130"
                                        name="reference_style" value="Harvard" get-data="reference-style"
                                        {{ old('reference_style') == 'Harvard' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-130">Harvard</label>
                                
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-131"
                                        name="reference_style" value="Oxford" get-data="reference-style"
                                        {{ old('reference_style') == 'Oxford' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-131">Oxford</label>
                                
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-132"
                                        name="reference_style" value="Turabian" get-data="reference-style"
                                        {{ old('reference_style') == 'Turabian' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-132">Turabian</label>
                                
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-133"
                                        name="reference_style" value="Vancouver" get-data="reference-style"
                                        {{ old('reference_style') == 'Vancouver' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-133">Vancouver</label>
                                
                                    <input type="radio" autocomplete="off" class="summary btn-check" id="reference-style-134"
                                        name="reference_style" value="Other" get-data="reference-style"
                                        {{ old('reference_style') == 'Other' ? 'checked' : '' }}>
                                    <label class="label btn btn-outline-primary" for="reference-style-134">Other</label>
                                </div>

                                @error('reference_style')
                                    <div class="text-red-500">{{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <label for="deadline" class="form-label">Select Deadline:</label>
                                    <select name="deadline" id="deadline" get-data="deadline" class="summary border border-secondary form-select form-control get-fare" required="">
                                        <option hidden="" disabled="" selected="">Deadline</option>
                                        @foreach($deadline as $dead)
                                            <option value="{{ $dead->name }}" {{ old('deadline') ==  $dead->name ? "selected" : "" }} get-id="{{ $dead->id }}">
                                                {{ $dead->name .' ' .Carbon\Carbon::now()->addDays($dead->duration_in_days)->format('j \of F Y') }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('deadline')
                                        <div class="text-red-500">{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-12 col-lg-6 lg:mt-0 mt-3">
                                    <label for="pages" class="form-label">Select Pages:</label>
                                    <select name="no_of_pages" id="pages" get-data="pages" class="summary border border-secondary form-select form-control get-fare" required="">
                                        <option hidden="" disabled="" selected="">No. of Pages</option>
                                        @for ($i = 1; $i <= 200; $i++)
                                            <option get-id="{{ $i }}" {{ old('no_of_pages') ==  $i . ' Pages - ' . 250 * $i . ' Words' ? "selected" : "" }} 
                                            value="{{ $i . ' Pages - ' . 250 * $i . ' Words' }}">{{ $i . ' Pages - ' . 250 * $i . ' Words' }}</option>
                                        @endfor
                                    </select>
                                    @error('no_of_pages')
                                        <div class="text-red-500">{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <!--<div class="row py-3">-->
                            <!--    <div class="col-12 col-lg-6">-->
                            <!--        <label for="ppt_slides" class="form-label">Select PPT Slide:</label>-->
                            <!--        <select name="ppt_slide" id="slides" get-data="slides" class="summary border border-secondary form-select form-control get-fare" required="">-->
                            <!--            <option hidden="" disabled="" selected="">No of Slides</option>-->
                            <!--            @for ($i = 1; $i <= 100; $i++)-->
                            <!--                <option get-id="{{ $i }}" {{ old('ppt_slide') ==  $i ? "selected" : "" }} value="{{ $i }}">{{ $i . ' PPT Slides' }}</option>-->
                            <!--            @endfor-->
                            <!--        </select>-->
                            <!--    </div>-->
                            <!--    <div class="col-12 col-lg-6 lg:mt-0 mt-3">-->
                            <!--        <label for="sources" class="form-label">Sources to be Cited:</label>-->
                            <!--        <select name="sources_to_be_cited" id="sources" get-data="sources"-->
                            <!--            class="border border-secondary form-select form-control " required="">-->
                            <!--            @for($i=0; $i< 100; $i++)-->
                            <!--                <option value="{{ $i }}" {{ old('sources_to_be_cited') ==  $i  ? "selected" : "" }} >{{ $i }}</option>-->
                            <!--            @endfor-->
                            <!--        </select></div>-->
                            <!--</div>-->
                            <div class="">
                                <div class="col"><label for="spacing" class="form-label">Select
                                        Spacing:</label><select name="spacing" id="spacing"
                                        class="border border-secondary form-select form-control " required="">
                                        <option value="Double" >Double</option>
                                        <option value="Single" >Single</option>
                                    </select></div>
                                <!--<div class="col py-3 ">-->
                                <!--    <label for="poster" class="form-label">Select Poster:</label>-->
                                <!--    <select name="poster" id="posters" get-data="posters"-->
                                <!--        class="summary border border-secondary form-select form-control get-fare" required="">-->
                                <!--        <option hidden="" disabled="" selected="">No. of Posters</option>-->
                                <!--        @for ($i = 1; $i <= 100; $i++)-->
                                <!--            <option get-id="{{ $i }}" {{ old('poster') ==  $i ? "selected" : "" }} value="{{ $i }}">{{ $i . ' Posters' }}</option>-->
                                <!--        @endfor-->
                                <!--    </select></div>-->
                            </div>
                            <div class=" py-2 form-group">
                                <textarea name="details" id="paper_instructions" class="border border-secondary form-control control-1"
                                    placeholder="Write anything if you Feel Something Important For the Writer to Consider" rows="4">{{ old('details', '') }}</textarea>
                            </div>
                            <div class="row m-t-20 upload-art-work">
                                <div class="col-lg-12 col-md-12">
                                    <label for="artwork">Additional Material</label>
                                    <input type="file" class="form-control" id="artwork" name="files[]" ref="art_works" multiple="">
                                    <div id="file-names" class="file-names"></div>
                                    <p>You can use ctrl (key) to select multiple files</p>
                                </div>
                            </div>
                            <div class="row pt-3">
                                <div class="col-md-12"><span class="h2">Contact <span
                                            class="highlight-green">Information</span></span>
                                    <hr class="hr-line custom-hr">
                                </div>
                            </div>
                            <div class="row py-3">
                                <div class="col-12 col-lg-6">
                                    <label for="name" class="form-label">First Name:</label>
                                    <input type="text" name="name" id="name" get-data="name" class="summary border border-secondary form-control "
                                        placeholder="Enter your full name" value="{{ old('name', '') }}">
                                    @error('name')
                                        <div class="text-red-500">{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="col-12 col-lg-6 lg:mt-0 mt-3">
                                    <label for="email" class="form-label">Email:</label>
                                    <input type="email" name="email" id="email" get-data="email" class="summary border border-secondary form-control "
                                        placeholder="Enter Your Email"  value="{{ old('email', '') }}">
                                    @error('email')
                                        <div class="text-red-500">{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row py-2">
                                <div class="col-12 col-lg-6">
                                    <label for="phone" class="form-label">Phone:</label>
                                    <input type="text" id="phone" name="phone" type="tel" get-data="phone"  class="summary border border-secondary form-control @error('phone') error-field @enderror" placeholder="" value="{{ old('phone','') }}"/>
                                    <p id="valid-msg" class="hidden font-bold text-green-500">
                                        <i class="fa fa-check-circle  text-xl pt-2" aria-hidden="true"></i> Valid Number
                                    </p>
                                    <p id="error-msg" class="hidden text-red-500 font-bold"></p>
                                    @error('phone')
                                        <span class="text-red-500">{{ $message }}</span>
                                    @enderror
                                    <input type="hidden" name="phone" id="phone2" />
                                </div>
                                <div class="col-12 col-lg-6 lg:mt-0 mt-3">
                                    <label for="country" class="form-label">Select Country:</label>
                                    <select name="country" id="country" get-data="country" class="summary border border-secondary form-select form-control " >
                                        <option hidden="" value="0" disabled="" selected="">Country</option>
                                        @foreach($countries as $country)
                                            <option value="{{ $country->name }}" {{ old('country') ==  $country->name ? 'selected' : '' }}> {{ $country->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-12 col-lg-6">
                                <!-- Google Recaptcha -->
                                <div class="g-recaptcha mt-4" data-sitekey={{config('services.recaptcha.key')}}></div>
                            </div>
                            <input type="hidden" id="academic_level_id" name="academic_level_id" value="{{ old('academic_level_id') }}" >
                            <input type="hidden" id="deadline_id" name="deadline_id" value="{{ old('deadline_id') }}" >
                            <input type="hidden" id="no-of-pages" name="no_of_pages" value="{{ old('no_of_pages') }}" >
                            <div class="col-12 col-md-12 text-center mt-3">
                                <button role="button" type="submit" id="submit" disabled="disabled"
                                    class="btn bg-darkblue case-upper mb-2 mb-lg-0 text-white px-5 py-2 cursor-not-allowed">
                                    Submit
                                </button>
                            </div>
                        </div>
                        <div class="col-12 col-sm-12 col-md-5 col-lg-4 col-xl-4 lg:py-5 pb-5 remove-padding">
                            <div class="sticky-box">
                                <div class="order-summary-styling summary-box m-t-20 summary-order "><h4 class="h2 text-center">Order Summary</h4>
                                    <hr class="hr-line mx-auto text-center custom-hr-summary">
                                    
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6"><span
                                                class="d-block t-text">Academic Level:</span></div>
                                        <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <span id="academic-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                                class="d-block t-text">Paper Topic:</span></div>
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="topic-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                                class="d-block t-text">Type of Paper:</span></div>
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="type-of-paper-data" class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6 col-md-5">
                                            <span class="d-block t-text">Subject:</span></div>
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="subject-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7"><span
                                                class="d-block t-text">Reference Style:</span></div>
                                        <div class="col-6 col-sm-12 col-md-5 col-lg-5 col-xl-5">
                                            <span  id="reference-style-data"
                                                class="d-block t-text text-sm-start text-md-end"></span></div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                                class="d-block t-text">No. of Pages:</span></div>
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="pages-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                                class="d-block t-text">Urgency:</span></div>
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="deadline-data"
                                                class="d-block t-text text-sm-start text-md-end"></span></div>
                                    </div>
                                    <div class="d-flex mt-2">
                                        <span class="line-tag"></span>
                                        <p class="fw-normal">
                                            Personal Details
                                        </p>
                                        <span class="line-tag"></span>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-4 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                                class="d-block t-text">Name:</span></div>
                                        <div class="col-8 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="name-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-4 col-sm-12 col-md-3 col-lg-3 col-xl-3"><span
                                                class="d-block t-text">Email:</span></div>
                                        <div class="col-8 col-sm-12 col-md-9 col-lg-9 col-xl-9">
                                            <span id="email-data"
                                                class="d-block t-text text-sm-start text-md-end"></span></div>
                                    </div>
                                    <div class="row mt-1">
                                        <div class="col-4 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                                class="d-block t-text">Contact</span></div>
                                        <div class="col-8 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="phone-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-4 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                            class="d-block t-text">Country:</span>
                                        </div>
                                        <div class="col-8 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="country-data"
                                                class="d-block t-text text-sm-start text-md-end"></span>
                                        </div>
                                    </div>
                                    <div class="d-flex mt-2">
                                        <span class="line-tag"></span>
                                        <p class="fw-normal">
                                            Payment Amount
                                        </p>
                                        <span class="line-tag"></span>
                                    </div>
                                    <!--<div class="row mt-1">-->
                                    <!--    <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6"><span-->
                                    <!--            class="d-block t-text">Price Per Poster:</span></div>-->
                                    <!--    <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6">-->
                                    <!--        <span id="cost-per-poster"-->
                                    <!--            class="d-block t-text text-sm-start text-md-end">-</span>-->
                                    <!--    </div>-->
                                    <!--</div>-->
                                    <!--<div class="row mt-1">-->
                                    <!--    <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6"><span-->
                                    <!--            class="d-block t-text">Price Per Slide:</span></div>-->
                                    <!--    <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6">-->
                                    <!--        <span id="cost-per-slide"-->
                                    <!--            class="d-block t-text text-sm-start text-md-end">-</span></div>-->
                                    <!--</div>-->
                                    <div class="row mt-1">
                                        <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6"><span
                                                class="d-block t-text">Price Per Page:</span></div>
                                        <div class="col-6 col-sm-12 col-md-6 col-lg-6 col-xl-6">
                                            <span id="cost-per-page"
                                                class="d-block t-text text-sm-start text-md-end">-</span>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row">
                                        <div class="col-6 col-sm-12 col-md-5 col-lg-5 col-xl-5"><span
                                            class="d-block t-text fw-bold fs-5">Total Price:</span>
                                        </div>
                                        <div class="col-6 col-sm-12 col-md-7 col-lg-7 col-xl-7">
                                            <span id="total-cost" style="color: #192D48;"
                                                class="d-block t-text text-sm-start text-md-end fw-bold fs-5"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </form>
        </div>
    </section>
    <script src="{{ asset('js/jquery-3.3.1.min.js')}}"></script>
<script>
        $('.summary').on('change', function() {
            $('#' + $(this).attr('get-data') + '-data').html(this.value);
            // alert(this.value);
        });
        if( {{ old('pages') ? 'true' : 'false' }} ){
            $('.summary').change()
            $('.get-fare').change()
        }
        const fares = @json($fares);
        $(".get-fare").change(function() {
            const academic_level    = $('input[name="academic"]:checked').attr("get-id")
            const deadline          = $('#deadline option:selected').attr("get-id")
            const no_of_pages       = $('#pages option:selected').attr("get-id") == undefined ? "1" : $('#pages option:selected').attr("get-id");
            const no_of_slides      = $('#slides option:selected').attr("get-id") == undefined ? "0" : $('#slides option:selected').attr("get-id");
            const no_of_posters     = $('#posters option:selected').attr("get-id") == undefined ? "0" : $('#posters option:selected').attr("get-id");
            const currency          = ' AED';
            // alert(no_of_slides);
            fares.forEach(fare => {
                if (deadline == fare.deadline_id && academic_level == fare.academic_level_id) {
                    var total = (fare.per_slide_price * no_of_slides)  + (fare.per_poster_price * no_of_posters) + (fare.per_page_price * no_of_pages )
                    $('#total-cost').html(total.toLocaleString() + currency);
                    // alert(total);
                    $('#cost-per-page').html(fare.per_page_price + currency + " x " + no_of_pages );
                    $('#cost-per-slide').html(fare.per_slide_price + currency + " x " + no_of_slides);
                    $('#cost-per-poster').html(fare.per_poster_price + currency + " x " + no_of_posters);
                    $('#academic_level_id').val(academic_level);
                    $('#deadline_id').val(deadline);
                    $('#no-of-pages').val(no_of_pages);
                }
            });
        });
</script>

@endsection
@section('scripts')
    {{-- intl Tel Input JS --}}
    <script src="{{ asset('js/jquery-3.3.1.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
    <script>
        $(document).ready(function() {

            const phone     = document.querySelector("#phone");
            var errorMsg    = document.querySelector("#error-msg"),
            validMsg        = document.querySelector("#valid-msg");

            // here, the index maps to the error code returned from getValidationError - see readme
            var errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

            // initialise plugin
            const phoneInput = window.intlTelInput(phone, {
                preferredCountries: ["ae"],
                separateDialCode : true,
                dropdownContainer : document.body,
                customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                    return "e.g. " + selectedCountryPlaceholder;
                },
                initialCountry: "ae",
                geoIpLookup: function(callback) {
                    $.get("https://ipinfo.io/103.244.175.33?token=1fb4fdd88d0fa0", function() {}, "jsonp").always(function(resp) {
                    var countryCode = (resp && resp.country) ? resp.country : "ae";
                        // success(countryCode);
                        callback(countryCode);
                    });
                },
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            });

            var submit = $('#submit');

            var reset = function() {
                phone.classList.remove("error");
                phone.classList.remove("error-field");
                errorMsg.innerHTML = "";
                errorMsg.classList.add("hidden");
                validMsg.classList.add("hidden");
                submit.attr("disabled", true);
                submit.addClass("cusrsor-not-allowed");
            };

            // on blur: validate
            phone.addEventListener('blur', function() {
                reset();
                if (phone.value.trim()) {
                    if (phoneInput.isValidNumber()) {
                        validMsg.classList.remove("hidden");
                        submit.attr("disabled", false);
                    } else {
                        submit.attr("disabled", true);
                        phone.classList.add("error");
                        phone.classList.add("error-field");
                        var errorCode = phoneInput.getValidationError();
                        errorMsg.innerHTML = errorMap[errorCode];
                        errorMsg.classList.remove("hidden");
                    }
                }
            });

            // on keyup / change flag: reset
            phone.addEventListener('change', reset);
            phone.addEventListener('keyup', reset);

            $("#order-form").submit(function() {
                $("#order-form").find(":submit").attr("disabled", true);
                $("#submit").html("Submiting...");
                const phoneNumber = phoneInput.getNumber();
                $("#phone2").val(phoneNumber);
                return true;
                
            });

        });
    </script>
@endsection