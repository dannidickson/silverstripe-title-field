
<%-- Both TextField and DropdownField --%>
<% if $FieldList.Count == 2 %>
    <div class="input-group">
        $FieldList.first
        <label class="title-field-level-selector">
            $FieldList.last
        </label>
    </div>
<% else %>
    <%-- Only TextField (all levels disallowed) --%>
    $FieldList.first
<% end_if %>
