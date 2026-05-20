<script nonce="{{ csrf_token() }}">

    // create the assigned assets listing box for the right side of the screen
    $(function() {
        $('#assigned_user').on("change",function () {
            var userid = $('#assigned_user option:selected').val();

            if(userid=='') {
                console.warn('no user selected');
                $('#current_assets_box').fadeOut();
                $('#current_assets_content').html("");
            } else {

                $.ajax({
                    type: 'GET',
                    url: '{{ config('app.url') }}/api/v1/users/' + userid + '/assets',
                    headers: {
                        "X-Requested-With": 'XMLHttpRequest',
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr('content')
                    },

                    dataType: 'json',
                    success: function (data) {
                        $('#current_assets_box').fadeIn();

                        var table_html = '<div class="row">';
                        table_html += '<div class="col-md-12">';
                        table_html += '<table class="table table-striped">';
                        table_html += '<thead><tr>';
                        table_html += '<th></th>';
                        table_html += '<th>Équipements</th>';
                        table_html += '<th>Modèle</th>';
                        table_html += '<th>Catégorie</th>';
                        table_html += '<th>Date de sortie</th>';
                        table_html += '</tr></thead><tbody>';

                        $('#current_assets_content').append('');

                        // Helper pour formater les dates potentiellement envoyées comme objets
                        function formatDate(val) {
                            if (!val) return '';
                            if (typeof val === 'string') {
                                // Garde AAAA-MM-JJ si ISO, sinon renvoie tel quel
                                return val.length >= 10 ? val.substring(0,10) : val;
                            }
                            if (typeof val === 'object') {
                                if (val.date) return String(val.date).substring(0,10);
                                if (val.datetime) return String(val.datetime).substring(0,10);
                                if (val.value) return String(val.value).substring(0,10);
                                if (val.created_at) return formatDate(val.created_at);
                            }
                            return '';
                        }

                        if (data.rows.length > 0) {

                            for (var i in data.rows) {
                                var asset = data.rows[i];
                                table_html += '<tr>';
                                if (asset.image != null) {
                                    table_html += '<td class="col-md-1"><a href="' + asset.image + '" data-toggle="lightbox" data-type="image"><img src="' + asset.image + '" style="max-height: {{ $snipeSettings->thumbnail_max_h }}px; width: auto;"></a></td>';
                                } else {
                                    table_html += "<td></td> ";
                                }
                                table_html += '<td><a href="{{ config('app.url') }}/hardware/' + asset.id + '">';
                                // Équipements (use assigned name, fallback to model name)
                                var assetName = (asset && asset.name) ? asset.name : '';
                                if (!assetName && asset && asset.model && asset.model.name) {
                                    assetName = asset.model.name;
                                }
                                table_html += assetName ? assetName : '';
                                table_html += '</a></td>';

                                // Modèle
                                var modelName = (asset && asset.model && asset.model.name) ? asset.model.name : '';
                                table_html += '<td class="col-md-3">' + modelName + '</td>';

                                // Catégorie (support multiple shapes)
                                var categoryName = '';
                                if (asset && asset.category_name) { categoryName = asset.category_name; }
                                else if (asset && asset.category && asset.category.name) { categoryName = asset.category.name; }
                                else if (asset && asset.model && asset.model.category && asset.model.category.name) { categoryName = asset.model.category.name; }
                                table_html += '<td class="col-md-3">' + (categoryName || '') + '</td>';

                                // Date de sortie
                                var checkoutDate = '';
                                if (asset && asset.last_checkout) { checkoutDate = asset.last_checkout; }
                                else if (asset && asset.checkout_at) { checkoutDate = asset.checkout_at; }
                                else if (asset && asset.assigned && asset.assigned.pivot && asset.assigned.pivot.created_at) { checkoutDate = asset.assigned.pivot.created_at; }
                                table_html += '<td class="col-md-3">' + formatDate(checkoutDate) + '</td>';
                                table_html += "</tr>";
                            }
                        } else {
                            table_html += '<tr><td colspan="5">Aucun actif n\'est actuellement assigné à cet utilisateur.</td></tr>';
                        }
                        $('#current_assets_content').html(table_html + '</tbody></table></div></div>');

                    },
                    error: function (data) {
                        $('#current_assets_box').fadeOut();
                    }
                });
            }
        });
    });
</script>
