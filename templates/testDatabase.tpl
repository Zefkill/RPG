{extends file= 'layout.tpl'}
{block name= 'content'}
    <!-- Main content -->
    <div class="container mt-5">
        <h2>Test Database</h2>
        {if $message}
            <div class="alert alert-info" role="alert">
                {$message}
            </div>
        {/if}
        <form action="index.php?page=testDatabase" method="post">
            <button type="submit" class="btn btn-primary">Test Database</button>
        </form>

{/block}