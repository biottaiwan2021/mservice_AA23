import { HttpClient } from '@angular/common/http';
import { Injectable } from '@angular/core';
import { AutoCompleteService } from 'ionic2-auto-complete';
import { map } from 'rxjs/operators';
import { of } from 'rxjs/observable/of';
import { Observable } from 'rxjs/Observable';
@Injectable()
export class AutocompleteProvider implements AutoCompleteService{
  labelAttribute = 'name';
  private data:any[] = [];
  constructor(public http: HttpClient) {
    // console.log('Hello AutocompleteProvider Provider');

  }
  getResults(keyword:string):Observable<any[]> {
    let observable:Observable<any>;

    if (this.data.length === 0) {
      observable = this.http.get('https://web.ici-biot.com/ici/ap/ionic_app/mservice/read_from_sheet_name.php');
    } else {
      observable = of(this.data);
    }

    return observable.pipe(
      map((result) => {
          // console.log(result)
          return result.filter(
            (item) => {
              // console.log(item)
              // console.log(keyword)
              return item.name.toLowerCase().startsWith(
                  keyword.toLowerCase()
                  
              );
            }
          );
        }
      )
    );
  }
}
