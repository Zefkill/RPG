{extends file="layout.tpl"}

{block name="content"}
    <div class="alert alert-success" role="alert">
        Het karakter is succesvol aangemaakt!
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">New Character: {$newCharacter->getName()}</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Health: {$newCharacter->getHealth()}</li>
                <li class="list-group-item">Attack: {$newCharacter->getAttack()}</li>
                <li class="list-group-item">Defense: {$newCharacter->getDefense()}</li>
                <li class="list-group-item">Range: {$newCharacter->getRange()}</li>
                {if $newCharacter->getRole() == 'Tank' && $newCharacter->getShield() !== null}
                    <li class="list-group-item">Shield: {$newCharacter->getShield()}</li>
                {/if}
            </ul>
        </div>
    </div>

    <a href="index.php?page=characterList" class="btn btn-primary mt-3">Naar het overzicht</a>
{/block}
