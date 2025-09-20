<div
    style="text-align: center;"
>
    <form
        method="post"
        action="/senac"
    >
        @csrf

        <input 
            name= "email"
            type="text"
            placeholder="Digite seu email"
            value="elonmusk@senac.com.br"
        />

        </p>

        <input 
            name="passaword" 
            type="passaword"
            placeholder="Digite a senha"
            value="P@ssw0rd"
        />

        </p>

        <button type="submit">
            <b>ENTRAR</b>
        </button>

        <button>
            <a href="">
                <b>CADASTRAR</b>
            </a>
        </button>
    </form>
</div>
