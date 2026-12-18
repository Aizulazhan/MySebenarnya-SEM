<!DOCTYPE html>
<html>
  <head>
  <meta charset="utf-8">
  <title>Agency Performance Report</title>
  <style>
    body {
        font-family: sans-serif;
        font-size: 12px;
    } 
    
    h2 {
        text-align: center;
        margin-bottom: 20px; 
    }
  
    table {
        width: 100%;
        border-collapse: collapse;
        margin: auto; 
    } 
    
    th, td {
        border: 1px solid #333; 
        padding: 6px; 
        text-align: center; 
    } 
    
    th {
        background-color: #eee; 
    } 
  </style>
  </head> 
  <body> 
    <h2>Agency Performance Report</h2>
    <table>
      <thead>
          <tr>
              <th>Agency Name</th>
              <th>Assigned</th>
              <th>Resolved</th>
              <th>Avg Time (days)</th>
              <th>Pending</th>
          </tr>
      </thead>
      <tbody>
          @forelse($data as $item)
              <tr>
                  <td>{{ $item->agencyName }}</td>
                  <td>{{ $item->totalAssigned }}</td>
                  <td>{{ $item->totalResolved }}</td>
                  <td>{{ number_format($item->avgResolutionDays, 2) }}</td>
                  <td>{{ $item->pendingCount }}</td>
              </tr>
          @empty
              <tr>
                  <td colspan="5">No data available for the selected criteria.</td>
              </tr>
          @endforelse
      </tbody>
    </table>
  </body>
</html>