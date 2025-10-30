{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-4">
        <h2>Character Statistics</h2>

        <!-- Total Characters -->
        <div class="alert alert-info" role="alert">
            Total Characters Created: {$totalCharacters}
        </div>

        <!-- Character Types Table -->
        <h3>Character Types</h3>
        <table class="table table-striped">
            <thead>
            <tr>
                <th>Type</th>
                <th>Count</th>
            </tr>
            </thead>
            <tbody>
            {foreach from=$characterTypes key=type item=count}
                <tr>
                    <td>{$type}</td>
                    <td>{$count}</td>
                </tr>
            {/foreach}
            </tbody>
        </table>

        <!-- Character Names List -->
        <h3>Character Names</h3>
        <ul class="list-group">
            {foreach from=$characterNames item=name}
                <li class="list-group-item">{$name}</li>
            {/foreach}
        </ul>

        <!-- Buttons -->
        <div class="mt-4">
            <a href="index.php?page=resetStats" class="btn btn-danger me-2">Reset Statistics</a>
            <a href="index.php?page=recalculateStats" class="btn btn-primary">Recalculate Statistics</a>
        </div>
    </div>
{/block}