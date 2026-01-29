@section('style')
    <style>
        @import url(https://netdna.bootstrapcdn.com/font-awesome/3.2.1/css/font-awesome.css);
        @import url(http://fonts.googleapis.com/css?family=Calibri:400,300,700);

        fieldset,
        label {
            margin: 0;
            padding: 0;
        }

        /****** Style Star Rating Widget *****/

        .rating {
            border: none;
            margin-right: 49px;
        }

        .myratings {
            font-size: 85px;
            color: green;
        }

        .rating>[id^="star"] {
            display: none;
        }

        .rating>label:before {
            margin: 5px;
            font-size: 2.25em;
            font-family: FontAwesome;
            display: inline-block;
            content: "\f005";
        }

        .rating>.half:before {
            content: "\f089";
            position: absolute;
        }

        .rating>label {
            color: #ddd;
            float: right;
        }

        /***** CSS Magic to Highlight Stars on Hover *****/

        .rating>[id^="star"]:checked~label,
        /* show gold star when clicked */
        .rating:not(:checked)>label:hover,
        /* hover current star */
        .rating:not(:checked)>label:hover~label {
            color: #ffd700;
        }

        /* hover previous stars in list */

        .rating>[id^="star"]:checked+label:hover,
        /* hover current star when changing rating */
        .rating>[id^="star"]:checked~label:hover,
        .rating>label:hover~[id^="star"]:checked~label,
        /* lighten current selection */
        .rating>[id^="star"]:checked~label:hover~label {
            color: #ffed85;
        }

        .reset-option {
            display: none;
        }

        .reset-button {
            margin: 6px 12px;
            background-color: rgb(255, 255, 255);
            text-transform: uppercase;
        }

        .mt-100 {
            margin-top: 100px;
        }

        /* .card {
                                                                                    position: relative;
                                                                                    display: flex;
                                                                                    width: 350px;
                                                                                    flex-direction: column;
                                                                                    min-width: 0;
                                                                                    word-wrap: break-word;
                                                                                    background-color: #fff;
                                                                                    background-clip: border-box;
                                                                                    border: 1px solid #d2d2dc;
                                                                                    border-radius: 11px;
                                                                                    -webkit-box-shadow: 0px 0px 5px 0px rgb(249, 249, 250);
                                                                                    -moz-box-shadow: 0px 0px 5px 0px rgba(212, 182, 212, 1);
                                                                                    box-shadow: 0px 0px 5px 0px rgb(161, 163, 164);
                                                                                }
                                                                                .card .card-body {
                                                                                    padding: 1rem 1rem;
                                                                                }
                                                                                .card-body {
                                                                                    flex: 1 1 auto;
                                                                                    padding: 1.25rem;
                                                                                } */
    </style>
@endsection

<div class="modal fade" id="ratingModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header d-flex justify-content-end"><button class="btn btn-secondary" type="button"
                    data-dismiss="modal"><i class="fa fa-times" aria-hidden="true"></i></button></div>
            <div class="modal-body">
                <div class="container-xl px-4 mt-4">
                    <div class="row">
                        <div class="col-xl-10 mx-auto">
                            <div class="card mb-4">
                                <div class="card-header text-dark">Nilai produk</div>
                                <div class="card-body">

                                    <form method="POST" action="/rating" class="text-center">
                                        @csrf
                                        <span
                                            class="myratings">{{ $ratingUser !== null ? $ratingUser->rating : '0' }}</span>

                                        <h4 class="mt-1 text-dark">Nilai Produk</h4>
                                        <input type="hidden" name="produk_id" value="{{ $produk->id }}">


                                        @if ($ratingUser !== null)
                                            <fieldset class="rating">
                                                <input disabled type="radio" id="star5" name="rating"
                                                    value="5"
                                                    {{ $ratingUser->rating == 5 ? 'checked' : null }} /><label
                                                    class="full" for="star5" title="Awesome - 5 stars"></label>
                                                <input disabled type="radio" id="star4half" name="rating"
                                                    value="4.5"
                                                    {{ $ratingUser->rating == 4.5 ? 'checked' : null }} /><label
                                                    class="half" for="star4half"
                                                    title="Pretty good - 4.5 stars"></label>
                                                <input disabled type="radio" id="star4" name="rating"
                                                    value="4"
                                                    {{ $ratingUser->rating == 4 ? 'checked' : null }} /><label
                                                    class="full" for="star4" title="Pretty good - 4 stars"></label>
                                                <input disabled type="radio" id="star3half" name="rating"
                                                    value="3.5"
                                                    {{ $ratingUser->rating == 3.5 ? 'checked' : null }} /><label
                                                    class="half" for="star3half" title="Meh - 3.5 stars"></label>
                                                <input disabled type="radio" id="star3" name="rating"
                                                    value="3"
                                                    {{ $ratingUser->rating == 3 ? 'checked' : null }} /><label
                                                    class="full" for="star3" title="Meh - 3 stars"></label>
                                                <input disabled type="radio" id="star2half" name="rating"
                                                    value="2.5"
                                                    {{ $ratingUser->rating == 2.5 ? 'checked' : null }} /><label
                                                    class="half" for="star2half"
                                                    title="Kinda bad - 2.5 stars"></label>
                                                <input disabled type="radio" id="star2" name="rating"
                                                    value="2"
                                                    {{ $ratingUser->rating == 2 ? 'checked' : null }} /><label
                                                    class="full" for="star2" title="Kinda bad - 2 stars"></label>
                                                <input disabled type="radio" id="star1half" name="rating"
                                                    value="1.5"
                                                    {{ $ratingUser->rating == 1.5 ? 'checked' : null }} /><label
                                                    class="half" for="star1half" title="Meh - 1.5 stars"></label>
                                                <input disabled type="radio" id="star1" name="rating"
                                                    value="1"
                                                    {{ $ratingUser->rating == 1 ? 'checked' : null }} /><label
                                                    class="full" for="star1"
                                                    title="Sucks big time - 1 star"></label>
                                                <input disabled type="radio" id="starhalf" name="rating"
                                                    value="0.5"
                                                    {{ $ratingUser->rating == 0.5 ? 'checked' : null }} /><label
                                                    class="half" for="starhalf"
                                                    title="Sucks big time - 0.5 stars"></label>
                                                <input disabled type="radio" class="reset-option" name="rating"
                                                    value="reset" />
                                            </fieldset>
                                        @else
                                            <fieldset class="rating">
                                                <input type="radio" id="star5" name="rating"
                                                    value="5" /><label class="full" for="star5"
                                                    title="Awesome - 5 stars"></label>
                                                <input type="radio" id="star4half" name="rating"
                                                    value="4.5" /><label class="half" for="star4half"
                                                    title="Pretty good - 4.5 stars"></label>
                                                <input type="radio" id="star4" name="rating"
                                                    value="4" /><label class="full" for="star4"
                                                    title="Pretty good - 4 stars"></label>
                                                <input type="radio" id="star3half" name="rating"
                                                    value="3.5" /><label class="half" for="star3half"
                                                    title="Meh - 3.5 stars"></label>
                                                <input type="radio" id="star3" name="rating"
                                                    value="3" /><label class="full" for="star3"
                                                    title="Meh - 3 stars"></label>
                                                <input type="radio" id="star2half" name="rating"
                                                    value="2.5" /><label class="half" for="star2half"
                                                    title="Kinda bad - 2.5 stars"></label>
                                                <input type="radio" id="star2" name="rating"
                                                    value="2" /><label class="full" for="star2"
                                                    title="Kinda bad - 2 stars"></label>
                                                <input type="radio" id="star1half" name="rating"
                                                    value="1.5" /><label class="half" for="star1half"
                                                    title="Meh - 1.5 stars"></label>
                                                <input type="radio" id="star1" name="rating"
                                                    value="1" /><label class="full" for="star1"
                                                    title="Sucks big time - 1 star"></label>
                                                <input type="radio" id="starhalf" name="rating"
                                                    value="0.5" /><label class="half" for="starhalf"
                                                    title="Sucks big time - 0.5 stars"></label>
                                                <input type="radio" class="reset-option" name="rating"
                                                    value="reset" />
                                            </fieldset>
                                            <button class="btn btn-primary mt-4" type="submit">Simpan</button>
                                        @endif

                                        <!-- Submit button-->

                                    </form>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('script')
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <script>
        $(document).ready(function() {
            $("input[type='radio']").click(function() {
                var sim = $("input[type='radio']:checked").val();
                //alert(sim);
                if (sim < 3) {
                    $('.myratings').css('color', 'red');
                    $(".myratings").text(sim);
                } else {
                    $('.myratings').css('color', 'green');
                    $(".myratings").text(sim);
                }
            });
        });
    </script>
@endsection
