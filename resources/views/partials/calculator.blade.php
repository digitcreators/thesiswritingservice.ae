<div id="calculateForm">
    <div class="form1">
      <form action="/order-now" method="POST" accept-charset="utf-8"><input type="hidden" name="_token"
          value="iA2sHdlDq6yqyhRdgY5vu3OxYBbBwOM13YrbsfC2"><input type="hidden" name="_method" value="PATCH"><span
          class="h5 text-center">Calculate Your Price</span>
        <div class="row m-t-20">
          <div class="col">
            <select class="form-select get-fare" aria-label="Select Academic Level" name="academic" id="academic_level">
              @foreach($academic_levels as $academy)
                <option value="{{ $academy->id}}">{{$academy->name}}</option>
              @endforeach
            </select></div>
        </div>
        <div class="row m-t-20">
          <div class="col">
            <select name="type_of_paper" id="typeOfPaper" get-data="type-of-paper" class="summary form-select form-control border " required="">
              <option value="Admission Essays" >Admission Essays</option>
              <option value="Admission Services - Editing">Admission Services - Editing</option>
              <option value="Analytical Essay" >Analytical Essay</option>
              <option value="Annotated Bibliography" >Annotated Bibliography</option>
              <option value="Argumentative Essay" >Argumentative Essay</option>
              <option value="Article" >Article</option>
              <option value="Article Critique" >Article Critique</option>
              <option value="Assignment" >Assignment</option>
              <option value="Biography" >Biography</option>
              <option value="Book Report" >Book Report</option>
              <option value="Book Review" >Book Review</option>
              <option value="Brief Overview" >Brief Overview</option>
              <option value="Business Plan" >Business Plan</option>
              <option value="Capstone Project" >Capstone Project</option>
              <option value="Case Study" >Case Study</option>
              <option value="Contrast Essay" >Contrast Essay</option>
              <option value="Course Work" >Course Work</option>
              <option value="Coursework" >Coursework</option>
              <option value="Cover Letter" >Cover Letter</option>
              <option value="Critical Analysis" >Critical Analysis</option>
              <option value="Dissertation" >Dissertation</option>
              <option value="Dissertation Chapter" >Dissertation Chapter</option>
              <option value="Dissertation Chapter - Abstract" >Dissertation Chapter - Abstract</option>
              <option value="Dissertation" >Dissertation</option>
              <option value="Chapter - Discussion" >Chapter - Discussion</option>
              <option value="Dissertation Chapter - Introduction Chapter" >Dissertation Chapter - Introduction Chapter</option>
              <option value="Dissertation Chapter - Literature Review" >Dissertation Chapter - Literature Review</option>
              <option value="Dissertation Chapter - Result" >Dissertation Chapter - Result</option>
              <option value="Dissertation Chapter - Methodology" >Dissertation Chapter - Methodology</option>
              <option value="Dissertation/Thesis Proposal" >Dissertation/Thesis Proposal</option>
              <option value="EBooks" >EBooks</option>
              <option value="Editing" >Editing</option>
              <option value="Essay" >Essay</option>
              <option value="Exposition Writing" >Exposition Writing</option>
              <option value="Formatting" >Formatting</option>
              <option value="Lab Report" >Lab Report</option>
              <option value="Letter of Recommendation">Letter of Recommendation</option>
              <option value="Literature Review" >Literature Review</option>
              <option value="Math Problem" >Math Problem</option>
              <option value="Movie Review" >Movie Review</option>
              <option value="Multiple Choice Questions ( Non Time Framed )">Multiple Choice Questions ( Non Time Framed )</option>
              <option value="Multiple Choice Questions ( Time Framed )" >Multiple Choice Questions ( Time Framed )</option>
              <option value="News Release" >News Release</option>
              <option value="Paraphrasing" >Paraphrasing</option>
              <option value="Personal Statement" >Personal Statement</option>
              <option value="Power Point Presentation ( With Speaker Notes )">Power Point Presentation ( With Speaker Notes )</option>
              <option value="Power Point Presentation ( Without Speaker Notes)">Power Point Presentation ( Without Speaker Notes)</option>
              <option value="Power Point Presentation" >Power Point Presentation</option>
              <option value="Press Release" >Press Release</option>
              <option value="Project" >Project</option>
              <option value="Proofreading" >Proofreading</option>
              <option value="Quiz" >Quiz</option>
              <option value="Reaction Paper" >Reaction Paper</option>
              <option value="Reflection Paper" >Reflection Paper</option>
              <option value="Reflective Essay" >Reflective Essay</option>
              <option value="Reflective Writing" >Reflective Writing</option>
              <option value="Report" >Report</option>
              <option value="Research Essay" >Research Essay</option>
              <option value="Research Paper" >Research Paper</option>
              <option value="Research Proposal" >Research Proposal</option>
              <option value="Response Essay" >Response Essay</option>
              <option value="Response Paper" >Response Paper</option>
              <option value="Resume" >Resume</option>
              <option value="Rewriting" >Rewriting</option>
              <option value="Scholarship Essay" >Scholarship Essay</option>
              <option value="Speech/Presentation" >Speech/Presentation</option>
              <option value="Statement of Purpose" >Statement of Purpose</option>
              <option value="Term Paper" >Term Paper</option>
              <option value="Thesis" >Thesis</option>
          </select>
          </div>
        </div>
        <div class="row m-t-20">
          <div class="col">
            <select name="no_of_pages" id="pages" get-data="pages" class="get-fare border form-select form-control get-fare" required="">
              @for ($i = 1; $i <= 200; $i++)
                  <option get-id="{{ $i }}" {{ old('pages') ==  $i . ' Pages / ' . 250 * $i . ' Words' ? "selected" : "" }} value="{{ $i . ' Pages / ' . 250 * $i . ' Words' }}">{{ $i . ' Pages / ' . 250 * $i . ' Words' }}</option>
              @endfor
            </select>
          </div>
          <div class="col">
            <select class="form-select get-fare" aria-label="Select Deadline" name="deadline" id="deadline">
              @foreach($deadlines as $deadline)
                <option value="{{$deadline->id}}">{{$deadline->name}}</option>
              @endforeach
            </select></div>
        </div>
        <div class="text-center mt-3">
          <span class="c-text fw-normal">The price is <span class="fw-bold fs-5 ms-1" id="total-cost">8€</span>
          </span>
        </div>
        <div class="text-sm-start"><a href="{{ route('order')}}"
            class="btn btn-md d-block btn-dual-shade w-100 button-styling btn-new">
            Order Now!
          </a>
        </div>
      </form>
    </div>
  </div>
  @section('scripts')
        <script>
            const fares = @json($fares);
            $(".get-fare").change(function() {
                const academic_level    = $('#academic_level').val();
                const deadline          = $('#deadline').val();
                const no_of_pages       = $('#pages option:selected').attr("get-id") == undefined ? "1" : $('#pages option:selected').attr("get-id");
                const currency          = ' €';
                // alert(no_of_pages);
                fares.forEach(fare => {
                    if (deadline == fare.deadline_id && academic_level == fare.academic_level_id) {
                        // alert(fare.per_page_price);
                        $('#cost-per-page').html( (fare.per_page_price).toLocaleString() + currency);
                        $('#total-cost').html((fare.per_page_price * no_of_pages).toLocaleString() + currency);
                    }
                });
            });
        </script>
    @endsection