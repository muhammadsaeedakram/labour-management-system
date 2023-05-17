function convertToSlug(Text) {
    return Text.toLowerCase()
               .replace(/[^\w ]+/g, '')
               .replace(/ +/g, '-');
}

function createurl(value){
    $("#cat_name").val(value);
     var slug= convertToSlug(value);
      $('#sluggenrated').val(slug)
   }

