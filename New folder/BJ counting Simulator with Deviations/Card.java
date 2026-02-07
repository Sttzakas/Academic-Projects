
public class Card 
{
	int num ;
	String number ;
	enum sxima{KARDIA , ROMBOS , TRIFILI ,TOALLO};
	sxima shape ;

	public Card(int Num,sxima Shape)
	{
		this.num = Num ;
		this.shape = Shape ;
		if(Num == 1)
			this.number = "Assos" ;
		else if(Num == 2)
			this.number = "Duo" ;
		else if(Num == 3)
			this.number = "Tria" ;
		else if(Num == 4)
			this.number = "Tessera" ;
		else if(Num == 5)
			this.number = "Pente" ;
		else if(Num == 6)
			this.number = "Exi" ;
		else if(Num == 7)
			this.number = "Efta" ;
		else if(Num == 8)
			this.number = "Oxto" ;
		else if(Num == 9)
			this.number = "Ennia" ;
		else if(Num == 10)
			this.number = "Deka" ;
		else if(Num == 11)
			this.number = "Vales" ;
		else if(Num == 12)
			this.number = "Dama" ;
		else
			this.number = "Rigas" ;
	}
	
	public Card(String Number,sxima Shape)
	{
		this.shape = Shape ;
		if(Number == "Assos")
			this.num = 1 ;
		else if(Number == "Duo")
			this.num = 2 ;
		else if(Number == "Tria")
			this.num = 3 ;
		else if(Number == "Tessera")
			this.num = 4 ;
		else if(Number == "Pente")
			this.num = 5 ;
		else if(Number == "Exi")
			this.num = 6 ;
		else if(Number == "Efta")
			this.num = 7 ;
		else if(Number == "Oxto")
			this.num = 8 ;
		else if(Number == "Ennia")
			this.num = 9 ;
		else if(Number == "Deka")
			this.num = 10 ;
		else if(Number == "Vales")
			this.num = 11 ;
		else if(Number == "Dama")
			this.num = 12 ;
		else
			this.num = 13 ;
	}
	
	public int getCount()
	{
		if(num == 11)
			return 10 ;
		else if(num == 12)
			return 10 ;
		else if(num == 13)
			return 10 ;
		else if(num == 1)
		{
			return 1 ;
		}
		else
			return num ;
	}
	
	public String toString()
	{
		return number + " " + shape.toString() ;
	}
	
}
