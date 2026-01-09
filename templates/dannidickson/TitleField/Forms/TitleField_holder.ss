<div id="$HolderID" class="form-group field field CompositeField $extraClass">
    <% if $Title %>
        <label for="$InputID" id="title-$InputID" class="form-label form__field-label">$Title</label>
    <% end_if %>
    <div aria-labelledby="title-$InputID" class="form__fieldgroup form__field-holder">
        $Field
        <% if $Message %>
            <span class="message $MessageType">$Message</span>
        <% end_if %>
        <% if $Description %>
            <span class="description">$Description</span>
        <% end_if %>
    </div>
</div>
