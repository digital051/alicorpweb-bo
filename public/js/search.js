$( document ).ready(function() {
    renderFilter();


    $("#anio").change(function () {
        requestGet();
    });
    $("#mes").change(function () {
        requestGet();
    });
    $("#categoria").change(function () {
        requestGet();
    });
});
function deparam(query) {
    var pairs, i, keyValuePair, key, value = {};
    let map = [];
    // remove leading question mark if its there
    /*if (query.slice(0, 1) === '?') {
        query = query.slice(1);
    }*/
    if (query !== '') {
        pairs = query.split('&');
        for (i = 0; i < pairs.length; i += 1) {
            keyValuePair = pairs[i].split('=');
            key = decodeURIComponent(keyValuePair[0]);
            value = (keyValuePair.length > 1) ? decodeURIComponent(keyValuePair[1]) : undefined;
            //map[key] = value;
            map.push({ key,value  })
        }
    }
    return map;
}
function renderFilter(){
    let filters = readLocalStorage('searchfilter');
    if(filters){
        let params = deparam(filters.params);
        for (let filter of params){
            if(filter.key === 'anio'){
                $("#anio").val(filter.value);
            }

            if(filter.key === 'mes'){
                $("#mes").val(filter.value);
            }
            if(filter.key === 'categoria'){
                $("#categoria").val(filter.value);
            }
        }
    }
}
function requestGet(){
    let queryParams = $('#search-form').serialize();
    url = '' + '?' + queryParams;
    saveData({params:queryParams},'searchfilter')
    window.location.href = url
}
function saveData(datasearch,nameStorage){
    localStorage.setItem(nameStorage,JSON.stringify(datasearch));
}
let readLocalStorage= (nameStorage) => {
    let datasearch = localStorage.getItem(nameStorage);
    if(typeof(datasearch) !== 'undefined'){
      return JSON.parse(datasearch);
    }
    else{
      return null;
    }        
}
