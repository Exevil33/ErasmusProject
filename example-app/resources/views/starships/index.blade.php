<!doctype html>
<html lang="en">

    <head>
        <!-- Required meta tags -->
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Bootstrap CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css">
        <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
        <!-- OUR CSS -->
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <title>STARSHIPS CRUD</title>
    </head>
    <body>

    <!-- Navbar -->

    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">NOT-NAVBAR</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                <a class="nav-link active links" aria-current="page" href="/">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link active links disabled" href="companies">CompanyCRUD</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active links" href="starships">StarshipCRUD</a>
                </li>
            </ul>
            </div>
        </div>
    </nav>

    <!-- DIFFERENT VIEWS -->
    <div class="row margins">

      <div class="col-4"></div>
      <div class="col-4">
        <div class="btn-group " role="group" aria-label="Basic mixed styles example">
          <button class="glow-on-hover btn" type="button" id="normal">NORMAL VIEW</button>
          <button class="glow-on-hover btn" type="button" id="table">TABLE VIEW</button>
        </div>
      </div>
      <div class="col-4"></div>
    </div>

    <!-- SHIPS PRINTING -->

    <div class="container bg-dark" id="list">
      <div class="list-group">
        <a href="#" class="bg-dark list-group-item list-group-item-action disabled " aria-current="true">
          <p class="text-center text-warning">STARSHIP-LIST</p>
        </a>
      </div>
    </div>
    @foreach ($starships as $i => $starship)
    <div class="container spaces" id="div{{ $i+1 }}">
        
      <div class="list-group dark">
        <button type="button" class="bg-dark list-group-item list-group-item-action text-white" id="a{{ $i+1 }}">{{ $starship->name }}</button>
      </div>
    </div> 
  @endforeach

  @foreach ($starships as $i => $starship)

  <div class="container starshipview" id="cont{{ $i+1 }}">

    <div class="accordion-item bg-black">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
          {{ $starship->name }}
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
        <div class="accordion-body">
          <div class="row">

            <div class="col-6 text-center text-decoration">model</div>
            <div class="col-6">
              @if ($starship->model==="unknown")
                <p class="text-white">none</p>
              @else
                <p class="text-white">{{ $starship->model }}</p>
              
              @endif
            </div>
            
            <div class="col-6 text-center text-decoration">manufacturer</div>
            <div class="col-6">
              @if ($starship->manufacturer==="unknown")
                <p class="text-white">none</p>
              @else
              <p class="text-white">{{ $starship->manufacturer }}</p>
              @endif
              
            </div>
                         
            <div class="col-6 text-center text-decoration">cost_in_credits</div>
            <div class="col-6">
              @if ($starship->cost_in_credits==="unknown")
                <p class="text-white">none</p>
              @else
              <p class="text-white">{{ $starship->cost_in_credits }}</p>
              @endif
            </div>
                         
            <div class="col-6 text-center text-decoration">length</div>
            <div class="col-6">
              @if ($starship->length==="unknown")
                <p class="text-white">none</p>
              @else
              <p class="text-white">{{ $starship->length }}</p>
              @endif
            </div>
                         
            <div class="col-6 text-center text-decoration">max_atmosphering_speed</div>
            <div class="col-6">
              @if ($starship->max_atmosphering_speed==="unknown")
                <p class="text-white">none</p>
              @else
              <p class="text-white">{{ $starship->max_atmosphering_speed }}</p>
              @endif
            </div>
                         
            <div class="col-6 text-center text-decoration">crew</div>
            <div class="col-6">
              @if ($starship->crew==="unknown")
                <p class="text-white">none</p>
              @else
              <p class="text-white">{{ $starship->crew }}</p>
              @endif
              
            </div>
                         
            <div class="col-6 text-center text-decoration">passengers</div>
            <div class="col-6">
              @if ($starship->passengers  ==="unknown")
                <p class="text-white">none</p>
              @else
                <p class="text-white">{{ $starship->passengers }}</p>
              @endif
              
            </div>
                         
            <div class="col-6 text-center text-decoration">cargo_capacity</div>
            <div class="col-6">
              @if ($starship->cargo_capacity ==="unknown")
                <p class="text-white">none</p>
              @else
                <p class="text-white">{{ $starship->cargo_capacity }}</p>
              @endif
              
            </div>
                         
            <div class="col-6 text-center text-decoration">consumables</div>
            <div class="col-6">
              @if ($starship->consumables==="unknown")
                <p class="text-white">none</p>
              @else
              <p class="text-white">{{ $starship->consumables }}</p>
              @endif
            </div>
                         
            <div class="col-6 text-center text-decoration">hyperdrive_rating</div>
            <div class="col-6">
              @if ($starship->hyperdrive_rating==="unknown")
                <p class="text-white">none</p>
              @else
                <p class="text-white">{{ $starship->hyperdrive_rating }}</p>
              @endif
            </div>
                         
            <div class="col-6 text-center text-decoration">MGLT</div>
            <div class="col-6">
              @if ($starship->MGLT==="unknown")
                <p class="text-white">none</p>
              @else
                <p class="text-white">{{ $starship->MGLT }}</p>
              @endif
            </div>
            
            <div class="col-6 text-center text-decoration">starship_class</div>
            <div class="col-6">
              @if ($starship->starship_class==="unknown")
                <p class="text-white">none</p>
              @else
                <p class="text-white">{{ $starship->starship_class }}</p>
              @endif
            </div>
          </div>
          
            


            <button type="button" class="btn btn-outline-info" id="back{{ $i+1 }}">Back</button>
        </div>
      </div>
    </div>
  </div>
  @endforeach

<!--DATATABLE VIEW-->
  <div class="container" id="tableView">

    <table id="example" class="table table-striped" style="width:100%">
      <thead>
          <tr>
            <th class="text-warning">Name</th>
            <th class="text-warning">Model</th>
            <th class="text-warning">Manufacturer</th>
            <th class="text-warning">Credits</th>
            <th class="text-warning">Length</th>
            <th class="text-warning">Atmosphering_Speed</th>
            <th class="text-warning">Crew</th>
            <th class="text-warning">Capacity</th>
            <th class="text-warning">Consumables</th>
            <th class="text-warning">Hyperdrive_Rating</th>
            <th class="text-warning">MGL</th>
            <th class="text-warning">Starship_Class</th>
          </tr>
      </thead>
      <tbody>
        @foreach ($starships as $i => $starship)
          
        <tr>
            <td class="text-white">{{ $starship->name }}</td>
            <td class="text-white">{{ $starship->model }}</td>
            <td class="text-white">{{ $starship->manufacturer }}</td>
            <td class="text-white">{{ $starship->cost_in_credits }}</td>
            <td class="text-white">{{ $starship->length }}</td>
            <td class="text-white">{{ $starship->max_atmosphering_speed }}</td>
            <td class="text-white">{{ $starship->crew }}</td>
            <td class="text-white">{{ $starship->cargo_capacity }}</td>
            <td class="text-white">{{ $starship->consumables }}</td>
            <td class="text-white">{{ $starship->hyperdrive_rating }}</td>
            <td class="text-white">{{ $starship->MGLT }}</td>
            <td class="text-white">{{ $starship->starship_class }}</td>
        </tr>

        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th class="text-warning">Name</th>
            <th class="text-warning">Model</th>
            <th class="text-warning">Manufacturer</th>
            <th class="text-warning">Credits</th>
            <th class="text-warning">Length</th>
            <th class="text-warning">Atmosphering_Speed</th>
            <th class="text-warning">Crew</th>
            <th class="text-warning">Capacity</th>
            <th class="text-warning">Consumables</th>
            <th class="text-warning">Hyperdrive_Rating</th>
            <th class="text-warning">MGL</th>
            <th class="text-warning">Starship_Class</th>
        </tr>
    </tfoot>
</table>

  </div>
        <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
      <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
      <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
      <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="{{ asset('js/listing.js') }}" ></script>
    </body>
    </html>


