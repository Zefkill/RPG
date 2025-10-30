{extends file="layout.tpl"}

{block name="content"}
    <div class="container mt-5">
        <div class="card">
            <div class="card-header">
                <h4>Character List</h4>
            </div>
            <div class="card-body">
                {if $characters|@count > 0}
                    <table class="table table-bordered table-striped">
                        <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Health</th>
                            <th>Attack</th>
                            <th>Defense</th>
                            <th>Range</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        {foreach from=$characters item=character}
                            <tr>
                                <td>{$character->getName()}</td>
                                <td>{$character->getRole()}</td>
                                <td>{$character->getHealth()}</td>
                                <td>{$character->getAttack()}</td>
                                <td>{$character->getDefense()}</td>
                                <td>{$character->getRange()}</td>
                                <td>
                                    <a href="index.php?page=viewCharacter&name={$character->getName()}" class="btn btn-primary btn-sm">View</a>
                                    <a href="index.php?page=deleteCharacter&name={$character->getName()}" class="btn btn-danger btn-sm">Delete</a>
                                </td>
                            </tr>
                        {/foreach}
                        </tbody>
                    </table>
                {else}
                    <p>No characters in the list yet.</p>
                {/if}
            </div>
        </div>
    </div>
{/block}
