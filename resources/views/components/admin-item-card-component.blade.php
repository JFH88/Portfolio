<div class="col-lg-12">
    <div style="list-style-type:none;" class="info-wrap">
        <div style="display: flex; flex-direction: row;justify-content: space-between;">
                <div style="display: flex; flex-direction: column;">
                    {{ $slot }}
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn-get-started">Delete</button>
                </form>
            </div>
        </div>
    </div>
</div>
